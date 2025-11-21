<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of orders.
     */
    public function index(Request $request)
    {
        $ordersQuery = Order::with('user')
            ->orderByDesc('created_at');

        // Filter by status if provided
        if ($status = $request->get('status')) {
            $ordersQuery->where('status', $status);
        }

        // Filter by user if provided
        if ($userId = $request->get('user_id')) {
            $ordersQuery->where('user_id', $userId);
        }

        // Filter by date range
        if ($fromDate = $request->get('from_date')) {
            $ordersQuery->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate = $request->get('to_date')) {
            $ordersQuery->whereDate('created_at', '<=', $toDate);
        }

        $orders = $ordersQuery->paginate(15);

        $summary = [
            'total' => Order::count(),
            'paid' => Order::where('status', 'paid')->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'failed' => Order::where('status', 'failed')->count(),
            'refunded' => Order::where('status', 'refunded')->count(),
            'total_revenue' => Order::where('status', 'paid')->sum('amount'),
        ];

        return view('admin.orders.index', [
            'orders' => $orders,
            'summary' => $summary,
        ]);
    }

    /**
     * Display a single order.
     */
    public function show(Order $order)
    {
        $order->load('user');

        return view('admin.orders.show', [
            'order' => $order,
        ]);
    }
}
