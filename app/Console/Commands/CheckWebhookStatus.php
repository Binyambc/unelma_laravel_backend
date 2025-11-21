<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Stripe\StripeClient;

class CheckWebhookStatus extends Command
{
    protected $signature = 'stripe:check-webhook-status';
    protected $description = 'Check if webhooks are working by comparing Stripe data with local database';

    public function handle()
    {
        $stripeSecret = config('services.stripe.secret');
        $webhookSecret = config('services.stripe.webhook_secret');
        
        $this->info('=== Webhook Configuration Check ===');
        $this->newLine();
        
        // Check configuration
        $this->info('Configuration:');
        $this->line('  STRIPE_SECRET: ' . (!empty($stripeSecret) ? '✅ Set' : '❌ Missing'));
        $this->line('  STRIPE_WEBHOOK_SECRET: ' . (!empty($webhookSecret) ? '✅ Set' : '❌ Missing'));
        $this->newLine();
        
        if (empty($stripeSecret)) {
            $this->error('STRIPE_SECRET is not configured!');
            return 1;
        }
        
        // Check recent activity
        $this->info('=== Recent Activity Check ===');
        $this->newLine();
        
        try {
            $stripe = new StripeClient($stripeSecret);
            
            // Get recent checkout sessions
            $sessions = $stripe->checkout->sessions->all([
                'limit' => 5,
                'status' => 'complete',
            ]);
            
            $this->info('Recent Checkout Sessions in Stripe:');
            $missingCount = 0;
            foreach ($sessions->data as $session) {
                $exists = Order::where('stripe_checkout_session_id', $session->id)->exists();
                $status = $exists ? '✅' : '❌ MISSING';
                if (!$exists) $missingCount++;
                
                $this->line("  {$status} {$session->id}");
                $this->line("     Created: " . date('Y-m-d H:i:s', $session->created));
                $this->line("     Amount: " . ($session->amount_total / 100) . ' ' . strtoupper($session->currency));
            }
            
            $this->newLine();
            
            if ($missingCount > 0) {
                $this->warn("⚠️  Found {$missingCount} missing order(s)!");
                $this->info("Run: php artisan stripe:sync-orders --limit=10");
                $this->newLine();
            }
            
            // Check webhook logs
            $this->info('=== Webhook Logs Check ===');
            $this->newLine();
            
            $logFile = storage_path('logs/laravel.log');
            if (file_exists($logFile)) {
                $recentLogs = shell_exec("tail -1000 {$logFile} | grep -i 'stripe webhook received' | tail -5");
                
                if (empty($recentLogs)) {
                    $this->error('❌ No webhook activity found in logs!');
                    $this->newLine();
                    $this->warn('This means webhooks are NOT being received.');
                    $this->info('See WEBHOOK_SETUP.md for configuration instructions.');
                } else {
                    $this->info('✅ Recent webhook activity found:');
                    $this->line($recentLogs);
                }
            }
            
        } catch (\Exception $e) {
            $this->error('Error checking status: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
