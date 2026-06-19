<div>
    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        @if ($returns->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No return requests. You can request returns from a delivered order.</p>
        @else
            <table class="w-full text-sm">
                <thead class="text-slate-500 bg-slate-50">
                    <tr>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Return</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Order</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Reason</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Refund</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($returns as $ret)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $ret->return_number }}</td>
                            <td class="px-5 py-3"><a href="{{ route('customer.orders.show', $ret->order) }}" class="text-brand-700">{{ $ret->order->order_number }}</a></td>
                            <td class="px-5 py-3 text-slate-500">{{ str($ret->reason)->limit(48) }}</td>
                            <td class="px-5 py-3"><x-badge :color="$ret->status === 'refunded' ? 'green' : ($ret->status === 'rejected' ? 'red' : 'amber')">{{ ucfirst($ret->status) }}</x-badge></td>
                            <td class="px-5 py-3 text-right">{{ $ret->refund_amount > 0 ? '₹'.number_format($ret->refund_amount, 2) : '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
