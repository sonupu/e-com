<div>
    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <x-stat label="Credit limit" :value="'₹'.number_format($user->credit_limit, 2)" icon="▣" />
        <x-stat label="Credit used" :value="'₹'.number_format($user->credit_used, 2)" icon="↘" />
        <x-stat label="Available" :value="'₹'.number_format($user->credit_available, 2)" icon="↗" />
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100"><h3 class="font-semibold text-slate-900">Account statement</h3></div>
        @if ($transactions->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No credit transactions yet.</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Date</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Type</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Note</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Amount</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Balance</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($transactions as $t)
                        <tr>
                            <td class="px-5 py-3 text-slate-500">{{ $t->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-3"><x-badge :color="$t->type === 'payment' ? 'green' : 'amber'">{{ ucfirst($t->type) }}</x-badge></td>
                            <td class="px-5 py-3 text-slate-500">{{ $t->note }}</td>
                            <td class="px-5 py-3 text-right {{ $t->type === 'payment' ? 'text-green-600' : 'text-slate-800' }}">₹{{ number_format($t->amount, 2) }}</td>
                            <td class="px-5 py-3 text-right font-medium">₹{{ number_format($t->balance, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
