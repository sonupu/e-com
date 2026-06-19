<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100"><h3 class="font-semibold text-slate-900">Monthly purchases</h3></div>
        @if ($monthly->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No data yet.</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500"><tr>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Month</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">Orders</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">Spend</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($monthly as $m)
                        <tr><td class="px-5 py-3">{{ $m->month }}</td><td class="px-5 py-3 text-right">{{ $m->orders }}</td><td class="px-5 py-3 text-right font-medium">₹{{ number_format($m->total, 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100"><h3 class="font-semibold text-slate-900">Top products</h3></div>
        @if ($topProducts->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No data yet.</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500"><tr>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Product</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">Qty</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">Value</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($topProducts as $p)
                        <tr><td class="px-5 py-3">{{ $p->name }}</td><td class="px-5 py-3 text-right">{{ $p->qty }}</td><td class="px-5 py-3 text-right font-medium">₹{{ number_format($p->total, 2) }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
