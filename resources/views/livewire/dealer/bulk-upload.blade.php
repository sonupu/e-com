<div>
    <div class="rounded-xl border border-slate-200 bg-white p-5">
        <h3 class="font-semibold text-slate-900">Bulk order upload</h3>
        <p class="text-sm text-slate-500 mt-1">Upload a CSV with columns <code class="bg-slate-100 px-1 rounded">sku,quantity</code>. We'll match SKUs and add them to your cart at your tier pricing.</p>

        <div class="mt-4 flex flex-wrap items-center gap-3">
            <input type="file" wire:model="file" accept=".csv,.txt" class="text-sm">
            <button wire:click="parse" wire:loading.attr="disabled" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700 disabled:opacity-60">
                <span wire:loading.remove wire:target="parse">Parse file</span>
                <span wire:loading wire:target="parse">Parsing…</span>
            </button>
            <a href="data:text/csv;charset=utf-8,sku%2Cquantity%0APOW-0500%2C50%0ASAF-0700%2C100" download="sample-bulk-order.csv" class="text-sm text-brand-700 hover:underline">Download sample CSV</a>
        </div>
        @error('file') <p class="text-red-600 text-xs mt-2">{{ $message }}</p> @enderror
    </div>

    @if ($parsed)
        <div class="mt-6 rounded-xl border border-slate-200 bg-white overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900">Matched lines ({{ collect($rows)->where('matched', true)->count() }}/{{ count($rows) }})</h3>
                <button wire:click="addAllToCart" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">Add matched to cart</button>
            </div>
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">SKU</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Product</th>
                        <th scope="col" class="text-right px-5 py-2.5 font-medium">Qty</th>
                        <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($rows as $row)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs">{{ $row['sku'] }}</td>
                            <td class="px-5 py-3">{{ $row['product']->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-right">{{ $row['qty'] }}</td>
                            <td class="px-5 py-3">
                                @if ($row['matched']) <x-badge color="green">Matched</x-badge>
                                @else <x-badge color="red">SKU not found</x-badge> @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
