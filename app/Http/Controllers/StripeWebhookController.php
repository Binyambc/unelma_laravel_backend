<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Laravel\Cashier\Subscription;
use Stripe\Webhook;
use Symfony\Component\HttpFoundation\Response;

class StripeWebhookController extends Controller
{
    public function handle(Request $request): Response
    {
        $signature = $request->header('Stripe-Signature');
        $payload = $request->getContent();

        // Log all webhook attempts for debugging
        Log::info('Stripe webhook received', [
            'has_signature' => !empty($signature),
            'payload_size' => strlen($payload),
            'method' => $request->method(),
        ]);

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );
            
            Log::info('Stripe webhook event verified', [
                'event_type' => $event->type,
                'event_id' => $event->id,
            ]);
        } catch (\JSON\Exception $e) {
            // Invalid payload
            Log::warning('Stripe webhook invalid JSON payload', [
                'error' => $e->getMessage(),
            ]);
            return response('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Invalid signature
            Log::warning('Stripe webhook signature verification failed', [
                'error' => $e->getMessage(),
                'has_secret' => !empty(config('services.stripe.webhook_secret')),
            ]);
            return response('Invalid signature', 400);
        } catch (\Throwable $e) {
            Log::warning('Stripe webhook verification error', [
                'error' => $e->getMessage(),
                'class' => get_class($e),
            ]);
            return response('Webhook verification failed', 400);
        }

        // Check for duplicate events (idempotency)
        // Stripe recommends logging event IDs to prevent processing duplicates
        $eventKey = 'stripe_event_' . $event->id;
        if (Cache::has($eventKey)) {
            Log::info('Duplicate Stripe event received, skipping', [
                'event_id' => $event->id,
                'event_type' => $event->type,
            ]);
            return response('Event already processed', 200);
        }

        // Mark event as processed (store for 7 days to handle retries)
        Cache::put($eventKey, true, now()->addDays(7));

        // Process the event (synchronously for now - can be queued for heavy operations)
        // Stripe recommends returning 200 quickly, which we do after processing
        // For heavy operations, consider using Laravel queues: dispatch(new ProcessStripeWebhook($event));
        $this->processEvent($event);

        // Return 200 to acknowledge receipt (Stripe best practice)
        return response('Webhook received', 200);
    }

    /**
     * Process the webhook event
     * 
     * Note: For heavy operations, consider using Laravel queues to process asynchronously
     * This ensures we return 200 quickly to Stripe as recommended
     */
    protected function processEvent($event): void
    {
        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                Log::info('Checkout session completed', [
                    'session_id' => $session->id,
                    'client_reference_id' => $session->client_reference_id,
                    'metadata' => (array) $session->metadata,
                    'subscription' => $session->subscription ?? null,
                    'customer' => $session->customer ?? null,
                ]);

                // Try to get user from metadata first, then from customer
                $userId = null;
                if (isset($session->metadata->user_id)) {
                    $userId = $session->metadata->user_id;
                } elseif (isset($session->metadata['user_id'])) {
                    $userId = $session->metadata['user_id'];
                }

                $user = null;
                if ($userId) {
                    $user = User::find($userId);
                }

                // If user not found by ID, try to find by Stripe customer ID
                if (!$user && isset($session->customer)) {
                    $user = User::where('stripe_id', $session->customer)->first();
                }

                if (!$user) {
                    // Try to find user by email if available
                    if (isset($session->customer_email)) {
                        $user = User::where('email', $session->customer_email)->first();
                    }
                }

                if ($user) {
                    // Ensure the user has a Stripe customer ID
                    if (is_null($user->stripe_id)) {
                        $user->createAsStripeCustomer();
                    }

                    // Handle subscription mode
                    if ($session->subscription) {
                        try {
                            // Get the subscription from Stripe
                            $stripeSubscription = $user->stripe()->subscriptions->retrieve($session->subscription);

                            // Get subscription name from metadata (improved handling from version_4.1)
                            $subscriptionName = 'default';
                            if (isset($stripeSubscription->metadata->subscription_name)) {
                                $subscriptionName = $stripeSubscription->metadata->subscription_name;
                            } elseif (isset($stripeSubscription->metadata->name)) {
                                $subscriptionName = $stripeSubscription->metadata->name;
                            } elseif (isset($session->metadata->subscription_name)) {
                                $subscriptionName = $session->metadata->subscription_name;
                            } elseif (isset($session->metadata['subscription_name'])) {
                                $subscriptionName = $session->metadata['subscription_name'];
                            }

                            // Create or update the local subscription record (with service_name/plan_name from version_4)
                            $user->subscriptions()->updateOrCreate(
                                ['stripe_id' => $stripeSubscription->id],
                                [
                                    'name' => $subscriptionName,
                                    'service_name' => $stripeSubscription->metadata->service_name ?? $session->metadata->service_name ?? null,
                                    'plan_name' => $stripeSubscription->metadata->plan_name ?? $session->metadata->plan_name ?? null,
                                    'stripe_status' => $stripeSubscription->status,
                                    'stripe_price' => $stripeSubscription->items->data[0]->price->id,
                                    'quantity' => $stripeSubscription->items->data[0]->quantity,
                                    'trial_ends_at' => $stripeSubscription->trial_end ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->trial_end) : null,
                                    'ends_at' => null, // Reset ends_at for new subscriptions
                                ]
                            );
                            Log::info('Subscription created/updated via webhook for user', [
                                'user_id' => $user->id,
                                'subscription_id' => $stripeSubscription->id,
                                'status' => $stripeSubscription->status,
                            ]);
                        } catch (\Exception $e) {
                            Log::error('Failed to create/update subscription via webhook', [
                                'user_id' => $user->id,
                                'session_id' => $session->id,
                                'error' => $e->getMessage(),
                            ]);
                        }
                    }

                    // Create order record for completed checkout (from version_4)
                    if ($session->payment_status === 'paid' && $session->amount_total) {
                        try {
                            Order::updateOrCreate(
                                ['stripe_checkout_session_id' => $session->id],
                                [
                                    'user_id' => $user->id,
                                    'stripe_payment_intent_id' => $session->payment_intent ?? null,
                                    'amount' => $session->amount_total / 100, // Convert from cents
                                    'currency' => strtoupper($session->currency ?? 'usd'),
                                    'status' => $session->payment_status === 'paid' ? 'paid' : 'pending',
                                    'payment_method' => $session->payment_method_types[0] ?? null,
                                    'service_name' => $session->metadata->service_name ?? null,
                                    'plan_name' => $session->metadata->plan_name ?? null,
                                    'metadata' => (array) $session->metadata,
                                    'paid_at' => $session->payment_status === 'paid' ? now() : null,
                                ]
                            );
                            Log::info('Order created via webhook', ['user_id' => $user->id, 'session_id' => $session->id]);
                        } catch (\Exception $e) {
                            Log::error('Failed to create order via webhook', [
                                'user_id' => $user->id,
                                'session_id' => $session->id,
                                'error' => $e->getMessage(),
                            ]);
                        }
                    } else {
                        Log::warning('Checkout session completed but not paid or no amount', [
                            'session_id' => $session->id,
                            'payment_status' => $session->payment_status ?? 'unknown',
                            'amount_total' => $session->amount_total ?? 0,
                        ]);
                    }
                } else {
                    Log::warning('Checkout session completed but user not found', [
                        'session_id' => $session->id,
                        'user_id_from_metadata' => $session->metadata->user_id ?? null,
                        'client_reference_id' => $session->client_reference_id ?? null,
                        'customer_email' => $session->customer_email ?? null,
                    ]);
                }
                break;

            case 'customer.subscription.created':
                $stripeSubscription = $event->data->object;
                Log::info('Subscription created event received', [
                    'subscription_id' => $stripeSubscription->id,
                    'customer' => $stripeSubscription->customer,
                    'status' => $stripeSubscription->status,
                ]);

                // Find the user by Stripe customer ID
                $user = User::where('stripe_id', $stripeSubscription->customer)->first();

                if ($user) {
                    // Create or update the local subscription record
                    $user->subscriptions()->updateOrCreate(
                        ['stripe_id' => $stripeSubscription->id],
                        [
                            'name' => $stripeSubscription->metadata->subscription_name ?? $stripeSubscription->metadata->name ?? 'default',
                            'service_name' => $stripeSubscription->metadata->service_name ?? null,
                            'plan_name' => $stripeSubscription->metadata->plan_name ?? null,
                            'stripe_status' => $stripeSubscription->status,
                            'stripe_price' => $stripeSubscription->items->data[0]->price->id ?? null,
                            'quantity' => $stripeSubscription->items->data[0]->quantity ?? 1,
                            'trial_ends_at' => $stripeSubscription->trial_end ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->trial_end) : null,
                            'ends_at' => null,
                        ]
                    );
                    Log::info('Subscription created/updated via customer.subscription.created event', [
                        'user_id' => $user->id,
                        'subscription_id' => $stripeSubscription->id,
                    ]);
                } else {
                    Log::warning('User not found for subscription created event', [
                        'stripe_customer_id' => $stripeSubscription->customer,
                        'subscription_id' => $stripeSubscription->id,
                    ]);
                }
                break;

            case 'customer.subscription.updated':
            case 'customer.subscription.deleted':
            case 'customer.subscription.paused':
            case 'customer.subscription.resumed':
                $stripeSubscription = $event->data->object;
                Log::info('Subscription status event received', [
                    'subscription_id' => $stripeSubscription->id,
                    'status' => $stripeSubscription->status,
                    'event_type' => $event->type,
                ]);

                // Find the local subscription and update its status
                $subscription = Subscription::where('stripe_id', $stripeSubscription->id)->first();

                if ($subscription) {
                    $subscription->stripe_status = $stripeSubscription->status;
                    if (in_array($event->type, ['customer.subscription.deleted', 'customer.subscription.paused'])) {
                        $subscription->ends_at = \Carbon\Carbon::now();
                    } elseif ($event->type === 'customer.subscription.resumed') {
                        $subscription->ends_at = null;
                    }
                    $subscription->save();
                    Log::info('Local subscription status updated', ['subscription_id' => $subscription->id, 'new_status' => $subscription->stripe_status]);
                } else {
                    Log::warning('Subscription not found for status update', [
                        'stripe_subscription_id' => $stripeSubscription->id,
                        'event_type' => $event->type,
                    ]);
                }
                break;

            case 'invoice.payment_succeeded':
                $invoice = $event->data->object;
                Log::info('Invoice payment succeeded', [
                    'invoice_id' => $invoice->id,
                    'customer' => $invoice->customer,
                    'subscription' => $invoice->subscription ?? null,
                ]);

                // Find user by Stripe customer ID
                $user = User::where('stripe_id', $invoice->customer)->first();

                if ($user && $invoice->paid) {
                    // Create or update order record for subscription payment
                    // Use invoice ID as unique checkout_session_id to prevent duplicates
                    $checkoutSessionId = 'invoice_' . $invoice->id;
                    
                    Order::updateOrCreate(
                        ['stripe_checkout_session_id' => $checkoutSessionId],
                        [
                            'user_id' => $user->id,
                            'stripe_invoice_id' => $invoice->id,
                            'stripe_payment_intent_id' => $invoice->payment_intent ?? null,
                            'amount' => $invoice->amount_paid / 100, // Convert from cents
                            'currency' => strtoupper($invoice->currency ?? 'usd'),
                            'status' => 'paid',
                            'payment_method' => $invoice->payment_method ?? null,
                            'metadata' => [
                                'invoice_id' => $invoice->id,
                                'subscription_id' => $invoice->subscription ?? null,
                                'billing_reason' => $invoice->billing_reason ?? null,
                            ],
                            'paid_at' => isset($invoice->status_transitions->paid_at) ? \Carbon\Carbon::createFromTimestamp($invoice->status_transitions->paid_at) : now(),
                        ]
                    );
                    Log::info('Order created from invoice payment', ['user_id' => $user->id, 'invoice_id' => $invoice->id]);
                }
                break;

            case 'invoice.payment_failed':
                $invoice = $event->data->object;
                Log::warning('Invoice payment failed', [
                    'invoice_id' => $invoice->id,
                    'customer' => $invoice->customer,
                ]);
                // TODO: notify user / downgrade service
                break;

            default:
                Log::debug('Unhandled Stripe webhook', [
                    'type' => $event->type,
                    'event_id' => $event->id,
                ]);
        }
    }
}
