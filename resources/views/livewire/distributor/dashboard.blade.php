<div>
    <div class="rounded-xl bg-gradient-to-r from-brand-800 to-brand-600 text-white p-6 mb-6">
        <h2 class="text-lg font-semibold">{{ $user->company_name ?: $user->name }}</h2>
        <p class="text-brand-100 text-sm mt-1">Territory: <span class="font-semibold">{{ $user->territory ?? '—' }}</span></p>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
        <x-stat label="Dealers" :value="$dealerCount" icon="☻" />
        <x-stat label="Pending stock requests" :value="$pendingStock" icon="▣" />
        <x-stat label="Territory revenue" :value="'₹'.number_format($territoryRevenue, 2)" icon="₹" />
    </div>

    <div class="mt-6 rounded-xl border border-slate-200 bg-white overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 flex justify-between items-center">
            <h3 class="font-semibold text-slate-900">Top dealers</h3>
            <a href="{{ route('distributor.dealers') }}" class="text-sm text-brand-700 hover:underline">Manage dealers</a>
        </div>
        @forelse ($topDealers as $dealer)
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-100 last:border-0 text-sm">
                <span class="font-medium text-slate-800">{{ $dealer->company_name ?: $dealer->name }}</span>
                <span class="text-slate-500">₹{{ number_format($dealer->orders_sum_grand_total ?? 0, 2) }}</span>
            </div>
        @empty
            <p class="px-5 py-8 text-center text-slate-400 text-sm">No dealers onboarded yet.</p>
        @endforelse
    </div>
</div>
