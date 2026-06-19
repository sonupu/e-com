<div>
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-500">Your quote requests and their status.</p>
        <a href="{{ url('/rfq') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">+ New RFQ</a>
    </div>
    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        @if ($rfqs->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No quote requests yet.</p>
        @else
            <table class="w-full text-sm">
                <thead class="text-slate-500 bg-slate-50">
                    <tr>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">RFQ</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Items</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Approval</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Quoted</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($rfqs as $rfq)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3"><a href="{{ route('customer.rfqs.show', $rfq) }}" class="text-brand-700 font-medium">{{ $rfq->rfq_number }}</a></td>
                            <td class="px-5 py-3 text-slate-500">{{ $rfq->items_count }}</td>
                            <td class="px-5 py-3"><x-badge color="blue">{{ str($rfq->status)->headline() }}</x-badge></td>
                            <td class="px-5 py-3"><x-badge :color="$rfq->approval_status === 'approved' ? 'green' : ($rfq->approval_status === 'rejected' ? 'red' : 'amber')">{{ ucfirst($rfq->approval_status) }}</x-badge></td>
                            <td class="px-5 py-3 text-right font-medium">{{ $rfq->quoted_total ? '₹'.number_format($rfq->quoted_total, 2) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <div class="mt-4">{{ $rfqs->links() }}</div>
</div>
