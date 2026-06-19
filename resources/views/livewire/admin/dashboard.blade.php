<div>
    <div class="grid sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <x-stat label="Revenue" :value="'₹'.number_format($revenue, 0)" icon="₹" />
        <x-stat label="Orders" :value="$orderCount" icon="▦" />
        <x-stat label="Pending RFQs" :value="$pendingRfqs" icon="✎" />
        <x-stat label="Open tickets" :value="$openTickets" icon="☏" />
        <x-stat label="Products" :value="$productCount" icon="▥" />
        <x-stat label="Users" :value="$userCount" icon="☻" />
    </div>

    <div class="mt-6 grid lg:grid-cols-2 gap-6">
        <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 flex justify-between items-center">
                <h3 class="font-semibold text-slate-900">Recent orders</h3>
                <a href="{{ route('admin.orders') }}" class="text-sm text-brand-700 hover:underline">All orders</a>
            </div>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentOrders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3"><span class="font-medium text-slate-800">{{ $order->order_number }}</span><span class="block text-xs text-slate-400">{{ $order->user->name }}</span></td>
                            <td class="px-5 py-3"><x-badge :color="$order->statusColor()">{{ ucfirst($order->status) }}</x-badge></td>
                            <td class="px-5 py-3 text-right font-medium">₹{{ number_format($order->grand_total, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-8 text-center text-slate-400 text-sm">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100"><h3 class="font-semibold text-slate-900">Low stock alerts</h3></div>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    @forelse ($lowStock as $p)
                        <tr>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $p->name }}</td>
                            <td class="px-5 py-3 text-right"><x-badge :color="$p->stock < 10 ? 'red' : 'amber'">{{ $p->stock }} left</x-badge></td>
                        </tr>
                    @empty
                        <tr><td class="px-5 py-8 text-center text-slate-400 text-sm">Stock levels healthy.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
