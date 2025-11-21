<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Stripe\StripeClient;

class SyncStripeSubscriptions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stripe:sync-subscriptions {--limit=100 : Maximum number of subscriptions to sync}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync existing Stripe subscriptions to local database';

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

        $this->info('Starting Stripe subscriptions sync...');
        $this->newLine();

        try {
            $subscriptions = $stripe->subscriptions->all([
                'limit' => $limit,
            ]);

            foreach ($subscriptions->data as $stripeSubscription) {
                if ($this->syncSubscription($stripeSubscription)) {
                    $syncedCount++;
                } else {
                    $skippedCount++;
                }
            }

            $this->info("Processed " . count($subscriptions->data) . " subscriptions");
        } catch (\Exception $e) {
            $this->error('Error syncing subscriptions: ' . $e->getMessage());
            Log::error('Stripe subscription sync error', ['error' => $e->getMessage()]);
            return 1;
        }

        $this->newLine();
        $this->info("Sync complete! Synced: {$syncedCount}, Skipped: {$skippedCount}");
        
        return 0;
    }

    protected function syncSubscription($stripeSubscription): bool
    {
        // Skip if already exists
        $existing = \Laravel\Cashier\Subscription::where('stripe_id', $stripeSubscription->id)->first();
        if ($existing) {
            // Update existing subscription
            $existing->stripe_status = $stripeSubscription->status;
            $existing->service_name = $stripeSubscription->metadata->service_name ?? $existing->service_name;
            $existing->plan_name = $stripeSubscription->metadata->plan_name ?? $existing->plan_name;
            $existing->trial_ends_at = $stripeSubscription->trial_end ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->trial_end) : null;
            $existing->save();
            $this->line("  ↻ Updated subscription: {$stripeSubscription->id}");
            return false; // Don't count as "synced" since it already existed
        }

        // Find user by Stripe customer ID
        $user = User::where('stripe_id', $stripeSubscription->customer)->first();
        
        if (!$user) {
            $this->warn("  Skipping subscription {$stripeSubscription->id}: User not found (customer: {$stripeSubscription->customer})");
            return false;
        }

        // Create subscription
        $user->subscriptions()->create([
            'name' => $stripeSubscription->metadata->subscription_name ?? $stripeSubscription->metadata->name ?? 'default',
            'stripe_id' => $stripeSubscription->id,
            'stripe_status' => $stripeSubscription->status,
            'stripe_price' => $stripeSubscription->items->data[0]->price->id ?? null,
            'quantity' => $stripeSubscription->items->data[0]->quantity ?? 1,
            'service_name' => $stripeSubscription->metadata->service_name ?? null,
            'plan_name' => $stripeSubscription->metadata->plan_name ?? null,
            'trial_ends_at' => $stripeSubscription->trial_end ? \Carbon\Carbon::createFromTimestamp($stripeSubscription->trial_end) : null,
            'ends_at' => null,
        ]);

        $this->line("  ✓ Synced subscription: {$stripeSubscription->id}");
        return true;
    }
}
