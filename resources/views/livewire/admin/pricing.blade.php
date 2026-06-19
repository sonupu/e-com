<div class="grid lg:grid-cols-[320px_1fr] gap-6 items-start">
    <div class="rounded-xl border border-slate-200 bg-white p-4">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Find product…" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm mb-3">
        <ul class="space-y-1 max-h-[28rem] overflow-y-auto">
            @foreach ($products as $p)
                <li>
                    <button wire:click="selectProduct({{ $p->id }})"
                        @class(['w-full text-left rounded-lg px-3 py-2 text-sm', 'bg-brand-50 text-brand-700 font-medium' => $productId === $p->id, 'hover:bg-slate-50' => $productId !== $p->id])>
                        {{ $p->name }}<span class="block text-xs text-slate-400">{{ $p->sku }}</span>
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-5">
        @if (! $selected)
            <p class="text-slate-500 text-sm py-12 text-center">Select a product to manage its tier &amp; volume pricing.</p>
        @else
            <h3 class="font-semibold text-slate-900">{{ $selected->name }}</h3>
            <p class="text-sm text-slate-500 mb-4">Tier-based and quantity-break pricing.</p>

            <table class="w-full text-sm">
                <thead class="text-slate-500"><tr>
                    <th scope="col" class="text-left py-2 font-medium">Tier</th>
                    <th scope="col" class="text-left py-2 font-medium">Min qty</th>
                    <th scope="col" class="text-left py-2 font-medium">Price (₹)</th>
                    <th></th>
                </tr></thead>
                <tbody>
                    @foreach ($rows as $i => $row)
                        <tr wire:key="row-{{ $i }}">
                            <td class="py-1.5 pr-2">
                                <select wire:model="rows.{{ $i }}.tier" class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                                    <option value="retail">Retail</option><option value="silver">Silver</option><option value="gold">Gold</option><option value="platinum">Platinum</option>
                                </select>
                            </td>
                            <td class="py-1.5 pr-2"><input type="number" min="1" wire:model="rows.{{ $i }}.min_qty" class="w-24 rounded-lg border border-slate-300 px-2 py-1.5 text-sm"></td>
                            <td class="py-1.5 pr-2"><input type="number" step="0.01" wire:model="rows.{{ $i }}.price" class="w-32 rounded-lg border border-slate-300 px-2 py-1.5 text-sm"></td>
                            <td class="py-1.5"><button wire:click="removeRow({{ $i }})" class="text-slate-400 hover:text-red-600">✕</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <button wire:click="addRow" class="mt-3 text-sm text-brand-700 hover:underline">+ Add price row</button>
            <div class="mt-5"><button wire:click="save" class="rounded-lg bg-brand-600 px-5 py-2 text-sm text-white font-medium">Save pricing</button></div>
        @endif
    </div>
</div>
