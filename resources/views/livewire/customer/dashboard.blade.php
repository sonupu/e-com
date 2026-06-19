<div>
    <div class="grid sm:grid-cols-3 gap-4">
        <x-stat label="Total orders" :value="$orderCount" icon="▦" />
        <x-stat label="Open RFQs" :value="$openRfqs" icon="✎" />
        <x-stat label="Lifetime spend" :value="'₹'.number_format($spend, 2)" icon="₹" />
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white">
        <div class="flex items-center justify-between px-5 py-3 border-b border-slate-100">
            <h2 class="font-semibold text-slate-900">Recent orders</h2>
            <a href="{{ route('customer.orders') }}" class="text-sm text-brand-700 hover:underline">View all</a>
        </div>
        @if ($recentOrders->isEmpty())
            <p class="px-5 py-8 text-center text-slate-500 text-sm">No orders yet. <a href="{{ url('/') }}" class="text-brand-700">Start shopping →</a></p>
        @else
            <table class="w-full text-sm">
                <thead class="text-slate-500 bg-slate-50">
                    <tr>
                        <th scope="col" class="text-left px-5 py-2 font-medium">Order</th>
                        <th scope="col" class="text-left px-5 py-2 font-medium">Date</th>
                        <th scope="col" class="text-left px-5 py-2 font-medium">Status</th>
                        <th scope="col" class="text-right px-5 py-2 font-medium">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($recentOrders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3"><a href="{{ route('customer.orders.show', $order) }}" class="text-brand-700 font-medium">{{ $order->order_number }}</a></td>
                            <td class="px-5 py-3 text-slate-500">{{ $order->placed_at?->format('d M Y') }}</td>
                            <td class="px-5 py-3"><x-badge :color="$order->statusColor()">{{ ucfirst($order->status) }}</x-badge></td>
                            <td class="px-5 py-3 text-right font-medium">₹{{ number_format($order->grand_total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
