<div>
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <a href="{{ route('customer.orders') }}" class="text-sm text-slate-500 hover:text-brand-700">← Back to orders</a>
            <h2 class="text-xl font-bold text-slate-900 mt-1">Order {{ $order->order_number }}</h2>
            <p class="text-sm text-slate-500">Placed {{ $order->placed_at?->format('d M Y, h:i A') }}</p>
        </div>
        <div class="flex gap-2">
            <x-badge :color="$order->statusColor()">{{ ucfirst($order->status) }}</x-badge>
            <x-badge :color="$order->payment_status === 'paid' ? 'green' : 'amber'">{{ ucfirst($order->payment_status) }}</x-badge>
        </div>
    </div>

    <div class="grid lg:grid-cols-[1fr_320px] gap-6 items-start">
        <div class="space-y-6">
            <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-500">
                        <tr>
                            <th scope="col" class="text-left px-5 py-2.5 font-medium">Item</th>
                            <th scope="col" class="text-right px-5 py-2.5 font-medium">Price</th>
                            <th scope="col" class="text-right px-5 py-2.5 font-medium">Qty</th>
                            <th scope="col" class="text-right px-5 py-2.5 font-medium">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-5 py-3"><span class="font-medium text-slate-800">{{ $item->name }}</span><span class="block text-xs text-slate-400">{{ $item->sku }}</span></td>
                                <td class="px-5 py-3 text-right">₹{{ number_format($item->unit_price, 2) }}</td>
                                <td class="px-5 py-3 text-right">{{ $item->quantity }}</td>
                                <td class="px-5 py-3 text-right font-medium">₹{{ number_format($item->line_total, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($invoice)
                <div class="rounded-xl border border-brand-200 bg-brand-50/50 p-5 text-sm">
                    <h3 class="font-semibold text-slate-900">GST Invoice — {{ $invoice['invoice_number'] }}</h3>
                    <p class="text-slate-500 mt-1">IRP/IRN-ready payload (ClearTax integration-ready)</p>
                    <dl class="mt-3 grid grid-cols-2 gap-1 text-xs">
                        <dt class="text-slate-500">Seller GSTIN</dt><dd>{{ $invoice['seller']['gstin'] }}</dd>
                        <dt class="text-slate-500">Buyer</dt><dd>{{ $invoice['buyer']['legal_name'] }}</dd>
                        <dt class="text-slate-500">Taxable value</dt><dd>₹{{ number_format($invoice['totals']['taxable_value'], 2) }}</dd>
                        <dt class="text-slate-500">Tax total</dt><dd>₹{{ number_format($invoice['totals']['tax_total'], 2) }}</dd>
                        <dt class="text-slate-500 font-semibold">Grand total</dt><dd class="font-semibold">₹{{ number_format($invoice['totals']['grand_total'], 2) }}</dd>
                    </dl>
                </div>
            @endif

            <!-- Returns -->
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900">Returns</h3>
                    @if ($order->status === 'delivered' && ! $requestingReturn)
                        <button wire:click="$set('requestingReturn', true)" class="text-sm text-brand-700 hover:underline">Request a return</button>
                    @endif
                </div>
                @if ($requestingReturn)
                    <div class="mt-3">
                        <textarea wire:model="returnReason" rows="2" placeholder="Reason for return…" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                        @error('returnReason') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        <div class="mt-2 flex gap-2">
                            <button wire:click="submitReturn" class="rounded-lg bg-brand-600 px-3 py-1.5 text-sm text-white">Submit</button>
                            <button wire:click="$set('requestingReturn', false)" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">Cancel</button>
                        </div>
                    </div>
                @endif
                @forelse ($order->returns as $ret)
                    <div class="mt-3 flex items-center justify-between text-sm border-t border-slate-100 pt-2">
                        <span>{{ $ret->return_number }} — {{ str($ret->reason)->limit(40) }}</span>
                        <x-badge :color="$ret->status === 'refunded' ? 'green' : 'amber'">{{ ucfirst($ret->status) }}</x-badge>
                    </div>
                @empty
                    @unless ($requestingReturn) <p class="mt-2 text-sm text-slate-400">No returns for this order.</p> @endunless
                @endforelse
            </div>
        </div>

        <aside class="space-y-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
                <h3 class="font-semibold text-slate-900 mb-3">Summary</h3>
                <dl class="space-y-2">
                    <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd>₹{{ number_format($order->subtotal, 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">GST</dt><dd>₹{{ number_format($order->tax_total, 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">Shipping</dt><dd>₹{{ number_format($order->shipping_total, 2) }}</dd></div>
                    <div class="flex justify-between border-t border-slate-100 pt-2 font-bold"><dt>Total</dt><dd>₹{{ number_format($order->grand_total, 2) }}</dd></div>
                </dl>
                <div class="mt-4 space-y-2">
                    <button wire:click="showInvoice" class="w-full rounded-lg border border-slate-300 py-2 text-sm hover:bg-slate-50">View GST invoice</button>
                    <button wire:click="reorder" class="w-full rounded-lg bg-brand-600 py-2 text-sm text-white font-medium hover:bg-brand-700">Reorder</button>
                </div>
            </div>

            @if ($order->shipment_tracking)
                <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
                    <h3 class="font-semibold text-slate-900 mb-1">Shipment</h3>
                    <p class="text-slate-600">{{ $order->shipment_carrier }} · {{ $order->shipment_tracking }}</p>
                </div>
            @endif

            <div class="rounded-xl border border-slate-200 bg-white p-5 text-sm">
                <h3 class="font-semibold text-slate-900 mb-1">Shipping address</h3>
                <p class="text-slate-600">{{ collect($order->shipping_address)->filter()->implode(', ') }}</p>
            </div>
        </aside>
    </div>
</div>
