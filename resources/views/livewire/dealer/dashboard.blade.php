<div>
    <div class="rounded-xl bg-gradient-to-r from-brand-700 to-brand-600 text-white p-6 mb-6">
        <h2 class="text-lg font-semibold">Welcome, {{ $user->company_name ?: $user->name }}</h2>
        <p class="text-brand-100 text-sm mt-1">Your tier: <span class="font-semibold uppercase">{{ $user->price_tier }}</span> · Territory distributor: {{ optional($user->distributor)->company_name ?? '—' }}</p>
    </div>

    <div class="grid sm:grid-cols-4 gap-4">
        <x-stat label="Total orders" :value="$orderCount" icon="▦" />
        <x-stat label="This month" :value="'₹'.number_format($monthSpend, 2)" icon="₹" />
        <x-stat label="Open RFQs" :value="$openRfqs" icon="✎" />
        <x-stat label="Credit available" :value="'₹'.number_format($user->credit_available, 2)" :sub="'Limit ₹'.number_format($user->credit_limit, 2)" icon="▣" />
    </div>

    <div class="mt-6 grid lg:grid-cols-2 gap-6">
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Quick actions</h3>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <a href="{{ route('dealer.bulk') }}" class="rounded-lg border border-slate-200 p-3 hover:border-brand-300 hover:bg-slate-50">⇪ Bulk order upload</a>
                <a href="{{ route('dealer.pricing') }}" class="rounded-lg border border-slate-200 p-3 hover:border-brand-300 hover:bg-slate-50">₹ View dealer pricing</a>
                <a href="{{ url('/rfq') }}" class="rounded-lg border border-slate-200 p-3 hover:border-brand-300 hover:bg-slate-50">✎ Create RFQ</a>
                <a href="{{ route('dealer.credit') }}" class="rounded-lg border border-slate-200 p-3 hover:border-brand-300 hover:bg-slate-50">▣ Account statement</a>
            </div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5">
            <h3 class="font-semibold text-slate-900 mb-3">Recent orders</h3>
            @forelse ($recentOrders as $order)
                <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0 text-sm">
                    <a href="{{ route('customer.orders.show', $order) }}" class="text-brand-700">{{ $order->order_number }}</a>
                    <span class="text-slate-500">₹{{ number_format($order->grand_total, 2) }}</span>
                    <x-badge :color="$order->statusColor()">{{ ucfirst($order->status) }}</x-badge>
                </div>
            @empty
                <p class="text-sm text-slate-400">No orders yet.</p>
            @endforelse
        </div>
    </div>
</div>
