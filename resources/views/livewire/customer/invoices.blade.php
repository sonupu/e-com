<div>
    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        @if ($orders->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No invoices yet.</p>
        @else
            <table class="w-full text-sm">
                <thead class="text-slate-500 bg-slate-50">
                    <tr>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Invoice</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Order</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Date</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Payment</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Amount</th>
                        <th scope="col" class="px-5 py-2.5"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($orders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-800">INV-{{ $order->order_number }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $order->order_number }}</td>
                            <td class="px-5 py-3 text-slate-500">{{ $order->placed_at?->format('d M Y') }}</td>
                            <td class="px-5 py-3"><x-badge :color="$order->payment_status === 'paid' ? 'green' : 'amber'">{{ ucfirst($order->payment_status) }}</x-badge></td>
                            <td class="px-5 py-3 text-right font-medium">₹{{ number_format($order->grand_total, 2) }}</td>
                            <td class="px-5 py-3 text-right"><a href="{{ route('customer.orders.show', $order) }}" class="text-brand-700 hover:underline">View</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</div>
