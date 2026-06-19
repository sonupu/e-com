<div>
    <div class="flex items-center gap-3 mb-4">
        <label class="text-sm text-slate-500">Filter</label>
        <select wire:model.live="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <option value="">All statuses</option>
            @foreach (['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)
                <option value="{{ $s }}">{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Order</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Customer</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Payment</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                <th scope="col" class="text-right px-5 py-2.5 font-medium">Total</th>
                <th scope="col" class="px-5 py-2.5"></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($orders as $order)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3"><span class="font-medium text-slate-800">{{ $order->order_number }}</span><span class="block text-xs text-slate-400">{{ $order->placed_at?->format('d M Y') }}</span></td>
                        <td class="px-5 py-3">{{ $order->user->name }}</td>
                        <td class="px-5 py-3">
                            <x-badge :color="$order->payment_status === 'paid' ? 'green' : 'amber'">{{ ucfirst($order->payment_status) }}</x-badge>
                            @if ($order->payment_status !== 'paid') <button wire:click="markPaid({{ $order->id }})" class="ml-2 text-xs text-brand-700 hover:underline">Mark paid</button> @endif
                        </td>
                        <td class="px-5 py-3">
                            <select wire:change="setStatus({{ $order->id }}, $event.target.value)" class="rounded-lg border border-slate-300 px-2 py-1 text-xs">
                                @foreach (['pending','confirmed','processing','shipped','delivered','cancelled'] as $s)
                                    <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-5 py-3 text-right font-medium">₹{{ number_format($order->grand_total, 2) }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            @if (! $order->shipment_tracking)
                                <button wire:click="createShipment({{ $order->id }})" class="text-brand-700 hover:underline">Create shipment</button>
                            @else
                                <span class="text-xs text-slate-500">{{ $order->shipment_carrier }} · {{ $order->shipment_tracking }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $orders->links() }}</div>
</div>
