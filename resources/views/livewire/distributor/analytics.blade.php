<div>
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <x-stat label="Total dealers" :value="$dealerCount" icon="☻" />
        <x-stat label="Active dealers" :value="$activeDealers" icon="✓" />
        <x-stat label="Avg order value" :value="'₹'.number_format($avgOrder, 2)" icon="₹" />
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100"><h3 class="font-semibold text-slate-900">Territory performance (last 6 months)</h3></div>
        @if ($monthly->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No order data yet.</p>
        @else
            @php($max = max($monthly->max('total'), 1))
            <div class="p-5 space-y-3">
                @foreach ($monthly as $m)
                    <div>
                        <div class="flex justify-between text-sm mb-1"><span class="text-slate-600">{{ $m->month }}</span><span class="font-medium">₹{{ number_format($m->total, 2) }} · {{ $m->orders }} orders</span></div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden"><div class="h-full bg-brand-500" style="width: {{ round($m->total / $max * 100) }}%"></div></div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
