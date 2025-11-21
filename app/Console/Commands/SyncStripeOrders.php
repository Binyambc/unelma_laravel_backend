<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class SyncStripeOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stripe:sync-orders {--limit=100 : Maximum number of records to sync}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync existing Stripe checkout sessions and invoices to local orders table';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $stripeSecret = config('services.stripe.secret');
        
        if (empty($stripeSecret)) {
            $this->error('STRIPE_SECRET is not configured in your .env file');
            return 1;
        }

        $stripe = new StripeClient($stripeSecret);
        $limit = (int) $this->option('limit');
        $syncedCount = 0;
        $skippedCount = 0;

        $this->info('Starting Stripe orders sync...');
        $this->newLine();

        // Sync checkout sessions
        $this->info('Syncing checkout sessions...');
        try {
            $sessions = $stripe->checkout->sessions->all([
                'limit' => $limit,
                'status' => 'complete',
            ]);

            foreach ($sessions as $session) {
                if ($this->syncCheckoutSession($session)) {
                    $syncedCount++;
                } else {
                    $skippedCount++;
                }
            }

            $this->info("Processed " . count($sessions->data) . " checkout sessions");
        } catch (\Exception $e) {
            $this->error('Error syncing checkout sessions: ' . $e->getMessage());
            Log::error('Stripe sync error', ['error' => $e->getMessage()]);
        }

        $this->newLine();

        // Sync invoices
        $this->info('Syncing invoices...');
        try {
            $invoices = $stripe->invoices->all([
                'limit' => $limit,
                'status' => 'paid',
            ]);

            foreach ($invoices as $invoice) {
                if ($this->syncInvoice($invoice)) {
                    $syncedCount++;
                } else {
                    $skippedCount++;
                }
            }

            $this->info("Processed " . count($invoices->data) . " invoices");
        } catch (\Exception $e) {
            $this->error('Error syncing invoices: ' . $e->getMessage());
            Log::error('Stripe sync error', ['error' => $e->getMessage()]);
        }

        $this->newLine();
        $this->info("Sync complete! Synced: {$syncedCount}, Skipped: {$skippedCount}");
        
        return 0;
    }

    protected function syncCheckoutSession($session): bool
    {
        // Skip if already exists
        if (Order::where('stripe_checkout_session_id', $session->id)->exists()) {
            return false;
        }

        // Skip if not paid
        if ($session->payment_status !== 'paid' || !$session->amount_total) {
            return false;
        }

        // Find user
        $user = $this->findUser($session);
        
        if (!$user) {
            $this->warn("  Skipping session {$session->id}: User not found");
            return false;
        }

        // Create order
        Order::create([
            'user_id' => $user->id,
            'stripe_checkout_session_id' => $session->id,
            'stripe_payment_intent_id' => $session->payment_intent ?? null,
            'amount' => $session->amount_total / 100,
            'currency' => strtoupper($session->currency ?? 'usd'),
            'status' => 'paid',
            'payment_method' => $session->payment_method_types[0] ?? null,
            'service_name' => $session->metadata->service_name ?? null,
            'plan_name' => $session->metadata->plan_name ?? null,
            'metadata' => (array) $session->metadata,
            'paid_at' => $session->payment_status === 'paid' ? \Carbon\Carbon::createFromTimestamp($session->created) : null,
        ]);

        $this->line("  ✓ Synced checkout session: {$session->id}");
        return true;
    }

    protected function syncInvoice($invoice): bool
    {
        // Skip if already exists (using invoice ID as checkout_session_id)
        $checkoutSessionId = 'invoice_' . $invoice->id;
        if (Order::where('stripe_checkout_session_id', $checkoutSessionId)->exists()) {
            return false;
        }

        // Skip if not paid
        if ($invoice->status !== 'paid' || !$invoice->amount_paid) {
            return false;
        }

        // Find user by Stripe customer ID
        $user = User::where('stripe_id', $invoice->customer)->first();
        
        if (!$user) {
            $this->warn("  Skipping invoice {$invoice->id}: User not found (customer: {$invoice->customer})");
            return false;
        }

        // Create order
        Order::create([
            'user_id' => $user->id,
            'stripe_checkout_session_id' => $checkoutSessionId,
            'stripe_invoice_id' => $invoice->id,
            'stripe_payment_intent_id' => $invoice->payment_intent ?? null,
            'amount' => $invoice->amount_paid / 100,
            'currency' => strtoupper($invoice->currency ?? 'usd'),
            'status' => 'paid',
            'payment_method' => $invoice->payment_method ?? null,
            'metadata' => [
                'invoice_id' => $invoice->id,
                'subscription_id' => $invoice->subscription ?? null,
                'billing_reason' => $invoice->billing_reason ?? null,
            ],
            'paid_at' => isset($invoice->status_transitions->paid_at) 
                ? \Carbon\Carbon::createFromTimestamp($invoice->status_transitions->paid_at) 
                : \Carbon\Carbon::createFromTimestamp($invoice->created),
        ]);

        $this->line("  ✓ Synced invoice: {$invoice->id}");
        return true;
    }

    protected function findUser($session)
    {
        // Try metadata user_id
        if (isset($session->metadata->user_id)) {
            $user = User::find($session->metadata->user_id);
            if ($user) {
                return $user;
            }
        }

        // Try client_reference_id
        if ($session->client_reference_id) {
            $user = User::find($session->client_reference_id);
            if ($user) {
                return $user;
            }
        }

        // Try customer email
        if (isset($session->customer_email)) {
            $user = User::where('email', $session->customer_email)->first();
            if ($user) {
                return $user;
            }
        }

        // Try customer ID
        if (isset($session->customer)) {
            $user = User::where('stripe_id', $session->customer)->first();
            if ($user) {
                return $user;
            }
        }

        return null;
    }
}
