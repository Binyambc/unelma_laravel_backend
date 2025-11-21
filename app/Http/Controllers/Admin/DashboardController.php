<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\User;
use Laravel\Cashier\Subscription;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'admin_users' => User::where('is_admin', true)->count(),
            'customers' => User::where(function ($query) {
                $query->where('is_admin', false)
                    ->orWhereNull('is_admin');
            })->count(),
            'unread_messages' => ContactMessage::where(function ($query) {
                $query->where('is_read', false)->orWhereNull('is_read');
            })->count(),
            'total_subscriptions' => Subscription::count(),
            'active_subscriptions' => Subscription::where('stripe_status', 'active')->count(),
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('status', 'paid')->sum('amount'),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
