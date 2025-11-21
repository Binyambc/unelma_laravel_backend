<x-layout>
    <x-slot:title>
        Orders - {{ config('app.name') }}
    </x-slot:title>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-6 lg:py-8 space-y-4 sm:space-y-6 lg:space-y-8">
        <!-- Header Section -->
        <div class="flex flex-col space-y-4 sm:flex-row sm:items-center sm:justify-between sm:space-y-0">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Orders</h1>
                <p class="text-sm sm:text-base text-gray-600 mt-1">Track all completed payments and transactions.</p>
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                <a href="https://dashboard.stripe.com/" target="_blank"
                   class="inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <i class="fa-brands fa-stripe text-xs"></i>
                    <span>Open Stripe</span>
                </a>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 sm:p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">Total Orders</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-gray-900">{{ number_format($summary['total']) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-green-200 p-4 sm:p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">Paid</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-green-600">{{ number_format($summary['paid']) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-blue-200 p-4 sm:p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">Pending</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-blue-600">{{ number_format($summary['pending']) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-red-200 p-4 sm:p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">Failed</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-red-600">{{ number_format($summary['failed']) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-amber-200 p-4 sm:p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">Refunded</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-amber-600">{{ number_format($summary['refunded']) }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm border border-purple-200 p-4 sm:p-5 col-span-2 md:col-span-1">
                <p class="text-xs font-semibold uppercase text-gray-500">Total Revenue</p>
                <p class="mt-2 sm:mt-3 text-2xl sm:text-3xl font-bold text-purple-600">${{ number_format($summary['total_revenue'], 2) }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <!-- Header with Filter -->
            <div class="flex flex-col space-y-4 sm:flex-row sm:items-center sm:justify-between sm:space-y-0 px-4 sm:px-6 py-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="inline-flex items-center justify-center rounded-full bg-blue-100 text-blue-600 w-8 h-8 sm:w-10 sm:h-10 flex-shrink-0">
                        <i class="fa-solid fa-shopping-cart text-sm sm:text-base"></i>
                    </div>
                    <div>
                        <h2 class="text-base sm:text-lg font-semibold text-gray-900">Recent Orders</h2>
                        <p class="text-xs sm:text-sm text-gray-500 hidden sm:block">All completed payment transactions.</p>
                    </div>
                </div>

                <form method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                    <label for="status" class="sr-only">Status</label>
                    <select name="status" id="status"
                            class="flex-1 sm:flex-none rounded-lg border border-gray-300 bg-white py-2 px-3 text-sm text-gray-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-300">
                        <option value="">All Statuses</option>
                        <option value="paid" @selected(request('status') === 'paid')>Paid</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="failed" @selected(request('status') === 'failed')>Failed</option>
                        <option value="refunded" @selected(request('status') === 'refunded')>Refunded</option>
                    </select>
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Apply
                    </button>
                </form>
            </div>

            <!-- Desktop Table View -->
            <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Customer</th>
                        <th scope="col" class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Amount</th>
                        <th scope="col" class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Service/Plan</th>
                        <th scope="col" class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Payment Method</th>
                        <th scope="col" class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Paid At</th>
                        <th scope="col" class="px-4 lg:px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-semibold flex-shrink-0">
                                        {{ strtoupper(substr($order->user?->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 truncate">{{ $order->user?->name ?? 'Unknown User' }}</p>
                                        <p class="text-sm text-gray-500 truncate">{{ $order->user?->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">${{ number_format($order->amount, 2) }}</div>
                                <div class="text-sm text-gray-500 uppercase">{{ $order->currency }}</div>
                            </td>
                            <td class="px-4 lg:px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $order->service_name ?? '—' }}</div>
                                <div class="text-sm text-gray-500">{{ $order->plan_name ?? '—' }}</div>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap">
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize',
                                    'bg-green-100 text-green-700' => $order->status === 'paid',
                                    'bg-blue-100 text-blue-700' => $order->status === 'pending',
                                    'bg-red-100 text-red-700' => $order->status === 'failed',
                                    'bg-amber-100 text-amber-700' => $order->status === 'refunded',
                                    'bg-gray-200 text-gray-700' => !in_array($order->status, ['paid', 'pending', 'failed', 'refunded']),
                                ])>
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize">
                                {{ $order->payment_method ?? '—' }}
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <span class="hidden lg:inline">{{ $order->paid_at?->format('M j, Y H:i') ?? ($order->created_at->format('M j, Y H:i') ?? '—') }}</span>
                                <span class="lg:hidden">{{ $order->paid_at?->format('M j') ?? ($order->created_at->format('M j') ?? '—') }}</span>
                            </td>
                            <td class="px-4 lg:px-6 py-4 whitespace-nowrap text-sm">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.orders.show', $order->id) }}"
                                       class="inline-flex items-center rounded-md border border-gray-300 px-2 lg:px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-50 whitespace-nowrap">
                                        View
                                    </a>
                                    @if ($order->stripe_checkout_session_id)
                                        <a href="https://dashboard.stripe.com/payments/{{ $order->stripe_payment_intent_id ?? $order->stripe_checkout_session_id }}" target="_blank"
                                           class="inline-flex items-center rounded-md border border-blue-200 px-2 lg:px-3 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-50 whitespace-nowrap">
                                            Stripe
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 lg:px-6 py-10 text-center text-sm text-gray-500">
                                <div class="flex flex-col items-center gap-3">
                                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                        <i class="fa-solid fa-shopping-cart"></i>
                                    </div>
                                    <p class="font-semibold text-gray-700">No orders yet</p>
                                    <p class="text-sm text-gray-500 max-w-sm px-4">
                                        Once customers complete payments, their orders will show up here.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card View -->
            <div class="md:hidden divide-y divide-gray-200">
                @forelse ($orders as $order)
                    <div class="p-4 space-y-3">
                        <!-- Customer Info -->
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 font-semibold flex-shrink-0">
                                {{ strtoupper(substr($order->user?->name ?? 'U', 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $order->user?->name ?? 'Unknown User' }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $order->user?->email ?? 'N/A' }}</p>
                            </div>
                            <span @class([
                                'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold capitalize flex-shrink-0',
                                'bg-green-100 text-green-700' => $order->status === 'paid',
                                'bg-blue-100 text-blue-700' => $order->status === 'pending',
                                'bg-red-100 text-red-700' => $order->status === 'failed',
                                'bg-amber-100 text-amber-700' => $order->status === 'refunded',
                                'bg-gray-200 text-gray-700' => !in_array($order->status, ['paid', 'pending', 'failed', 'refunded']),
                            ])>
                                {{ $order->status }}
                            </span>
                        </div>

                        <!-- Order Details -->
                        <div class="grid grid-cols-2 gap-3 text-sm">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Amount</p>
                                <p class="font-medium text-gray-900">${{ number_format($order->amount, 2) }}</p>
                                <p class="text-xs text-gray-500 uppercase">{{ $order->currency }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 mb-1">Payment Method</p>
                                <p class="font-medium text-gray-900 capitalize">{{ $order->payment_method ?? '—' }}</p>
                            </div>
                        </div>

                        <!-- Service/Plan -->
                        @if($order->service_name || $order->plan_name)
                            <div class="text-sm">
                                <p class="text-xs text-gray-500 mb-1">Service/Plan</p>
                                <p class="font-medium text-gray-900">{{ $order->service_name ?? '—' }}</p>
                                <p class="text-xs text-gray-500">{{ $order->plan_name ?? '—' }}</p>
                            </div>
                        @endif

                        <!-- Dates -->
                        <div class="text-sm">
                            <p class="text-xs text-gray-500 mb-1">Paid At</p>
                            <p class="font-medium text-gray-900">{{ $order->paid_at?->format('M j, Y H:i') ?? ($order->created_at->format('M j, Y H:i') ?? '—') }}</p>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col gap-2 pt-2">
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">
                                View Details
                            </a>
                            @if ($order->stripe_checkout_session_id)
                                <a href="https://dashboard.stripe.com/payments/{{ $order->stripe_payment_intent_id ?? $order->stripe_checkout_session_id }}" target="_blank"
                                   class="w-full inline-flex items-center justify-center gap-2 rounded-md border border-blue-200 px-3 py-2 text-xs font-semibold text-blue-600 transition hover:bg-blue-50">
                                    <i class="fa-brands fa-stripe"></i>
                                    View in Stripe
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-10 text-center text-sm text-gray-500">
                        <div class="flex flex-col items-center gap-3">
                            <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                <i class="fa-solid fa-shopping-cart"></i>
                            </div>
                            <p class="font-semibold text-gray-700">No orders yet</p>
                            <p class="text-sm text-gray-500 max-w-sm px-4">
                                Once customers complete payments, their orders will show up here.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="px-4 sm:px-6 py-4 border-t border-gray-100">
                {{ $orders->withQueryString()->links() }}
            </div>
        </div>
    </div>
</x-layout>

