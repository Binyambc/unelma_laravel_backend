<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Get authenticated user's orders
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $query = $user->orders()->orderByDesc('created_at');

        // Filter by status if provided
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range if provided
        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $orders = $query->paginate($perPage);

        $ordersData = $orders->map(function ($order) {
            return [
                'id' => $order->id,
                'stripe_checkout_session_id' => $order->stripe_checkout_session_id,
                'amount' => (float) $order->amount,
                'currency' => $order->currency,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'service_name' => $order->service_name,
                'plan_name' => $order->plan_name,
                'paid_at' => $order->paid_at?->format('Y-m-d H:i:s'),
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $order->updated_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'success' => true,
            'orders' => $ordersData,
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    /**
     * Get a single order by ID
     */
    public function show(Request $request, $id)
    {
        $user = $request->user();

        $order = $user->orders()->findOrFail($id);

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'stripe_checkout_session_id' => $order->stripe_checkout_session_id,
                'stripe_payment_intent_id' => $order->stripe_payment_intent_id,
                'stripe_invoice_id' => $order->stripe_invoice_id,
                'amount' => (float) $order->amount,
                'currency' => $order->currency,
                'status' => $order->status,
                'payment_method' => $order->payment_method,
                'service_name' => $order->service_name,
                'plan_name' => $order->plan_name,
                'metadata' => $order->metadata,
                'paid_at' => $order->paid_at?->format('Y-m-d H:i:s'),
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $order->updated_at->format('Y-m-d H:i:s'),
            ],
        ]);
    }
}
