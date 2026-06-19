<div class="grid lg:grid-cols-[320px_1fr] gap-6 items-start">
    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <h3 class="font-semibold text-slate-900 mb-3">New stock request</h3>
        <div class="space-y-3">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Product</label>
                <select wire:model="product_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Select product…</option>
                    @foreach ($products as $p) <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->sku }})</option> @endforeach
                </select>
                @error('product_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Quantity</label>
                <input type="number" min="1" wire:model="quantity" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Note</label>
                <textarea wire:model="note" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            </div>
            <button wire:click="submit" class="w-full rounded-lg bg-brand-600 py-2 text-sm text-white font-medium">Submit request</button>
        </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100"><h3 class="font-semibold text-slate-900">Stock requests</h3></div>
        @if ($requests->isEmpty())
            <p class="px-5 py-10 text-center text-slate-500 text-sm">No stock requests yet.</p>
        @else
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500"><tr>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Request</th>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Product</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">Qty</th>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                    <th scope="col" class="px-5 py-2.5"></th>
                </tr></thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($requests as $r)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs">{{ $r->request_number }}</td>
                            <td class="px-5 py-3">{{ $r->product->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-right">{{ $r->quantity }}</td>
                            <td class="px-5 py-3"><x-badge :color="$r->status === 'fulfilled' ? 'green' : 'amber'">{{ ucfirst($r->status) }}</x-badge></td>
                            <td class="px-5 py-3 text-right">@if ($r->status !== 'fulfilled')<button wire:click="markFulfilled({{ $r->id }})" class="text-brand-700 hover:underline">Mark fulfilled</button>@endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
