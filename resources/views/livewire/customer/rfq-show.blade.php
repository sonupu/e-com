<div>
    <a href="{{ route('customer.rfqs') }}" class="text-sm text-slate-500 hover:text-brand-700">← Back to RFQs</a>
    <div class="flex flex-wrap items-center justify-between gap-3 mt-1 mb-4">
        <h2 class="text-xl font-bold text-slate-900">{{ $rfq->rfq_number }}</h2>
        <div class="flex gap-2">
            <x-badge color="blue">{{ str($rfq->status)->headline() }}</x-badge>
            <x-badge :color="$rfq->approval_status === 'approved' ? 'green' : ($rfq->approval_status === 'rejected' ? 'red' : 'amber')">Approval: {{ ucfirst($rfq->approval_status) }}</x-badge>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1fr_300px] gap-6 items-start">
        <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Item</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Qty</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Target</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Quoted</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($rfq->items as $item)
                        <tr>
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $item->name }}</td>
                            <td class="px-5 py-3 text-right">{{ $item->quantity }}</td>
                            <td class="px-5 py-3 text-right text-slate-500">{{ $item->target_price ? '₹'.number_format($item->target_price, 2) : '—' }}</td>
                            <td class="px-5 py-3 text-right font-semibold text-brand-700">{{ $item->quoted_price ? '₹'.number_format($item->quoted_price, 2) : 'Pending' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if ($rfq->notes)
                <div class="px-5 py-3 border-t border-slate-100 text-sm text-slate-500"><strong>Notes:</strong> {{ $rfq->notes }}</div>
            @endif
        </div>

        <aside class="space-y-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
                <h3 class="font-semibold text-slate-900 mb-2">Quote</h3>
                <div class="flex justify-between"><span class="text-slate-500">Total</span><span class="font-bold">{{ $rfq->quoted_total ? '₹'.number_format($rfq->quoted_total, 2) : '—' }}</span></div>
                @if ($rfq->valid_until)
                    <div class="flex justify-between mt-1"><span class="text-slate-500">Valid until</span><span class="{{ $rfq->isExpired() ? 'text-red-600' : '' }}">{{ $rfq->valid_until->format('d M Y') }}</span></div>
                @endif

                @if ($rfq->approval_status === 'approved' && $rfq->status !== 'converted' && ! $rfq->isExpired())
                    <button wire:click="acceptQuote" class="mt-4 w-full rounded-lg bg-brand-600 py-2 text-white font-medium hover:bg-brand-700">Accept & place order</button>
                @elseif ($rfq->status === 'converted')
                    <p class="mt-3 text-green-600 text-xs font-medium">✓ Converted to an order</p>
                @elseif ($rfq->isExpired())
                    <p class="mt-3 text-red-600 text-xs font-medium">This quote has expired.</p>
                @endif
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
                <h3 class="font-semibold text-slate-900 mb-2">Approval workflow</h3>
                <ol class="space-y-2">
                    @foreach ($rfq->approvals as $approval)
                        <li class="flex items-center justify-between">
                            <span class="text-slate-600">Level {{ $approval->level }}</span>
                            <x-badge :color="$approval->status === 'approved' ? 'green' : ($approval->status === 'rejected' ? 'red' : 'amber')">{{ ucfirst($approval->status) }}</x-badge>
                        </li>
                    @endforeach
                </ol>
            </div>
        </aside>
    </div>
</div>
