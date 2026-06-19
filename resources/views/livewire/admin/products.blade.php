<div>
    <div class="flex items-center justify-between gap-3 mb-4">
        <input type="search" wire:model.live.debounce.400ms="search" placeholder="Search products…" class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-64">
        <button wire:click="create" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">+ New product</button>
    </div>

    @if ($showForm)
        <div class="rounded-xl border border-brand-200 bg-white p-6 mb-6">
            <h3 class="font-semibold text-slate-900 mb-4">{{ $editingId ? 'Edit' : 'New' }} product</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Name</label>
                    <input type="text" wire:model="form.name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('form.name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Category</label>
                    <select wire:model="form.category_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Select…</option>
                        @foreach ($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
                    </select>
                    @error('form.category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">SKU</label>
                    <input type="text" wire:model="form.sku" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('form.sku') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Brand</label>
                    <input type="text" wire:model="form.brand" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="block text-xs text-slate-500 mb-1">MRP</label><input type="number" step="0.01" wire:model="form.mrp" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs text-slate-500 mb-1">Base price</label><input type="number" step="0.01" wire:model="form.base_price" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div><label class="block text-xs text-slate-500 mb-1">GST %</label><input type="number" step="0.01" wire:model="form.tax_rate" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs text-slate-500 mb-1">Stock</label><input type="number" wire:model="form.stock" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                    <div><label class="block text-xs text-slate-500 mb-1">Unit</label><input type="text" wire:model="form.unit" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-500 mb-1">Short description</label>
                    <input type="text" wire:model="form.short_description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs text-slate-500 mb-1">Description (HTML allowed)</label>
                    <textarea wire:model="form.description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
            </div>

            <!-- Specs -->
            <div class="mt-4">
                <label class="block text-xs text-slate-500 mb-2">Specifications</label>
                @foreach ($specs as $i => $spec)
                    <div class="flex gap-2 mb-2" wire:key="spec-{{ $i }}">
                        <input type="text" wire:model="specs.{{ $i }}.name" placeholder="Attribute" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <input type="text" wire:model="specs.{{ $i }}.value" placeholder="Value" class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <button wire:click="removeSpec({{ $i }})" class="text-slate-400 hover:text-red-600 px-2">✕</button>
                    </div>
                @endforeach
                <button wire:click="addSpec" class="text-sm text-brand-700 hover:underline">+ Add specification</button>
            </div>

            <div class="mt-4 flex items-center gap-4">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="form.is_active" class="rounded border-slate-300"> Active</label>
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="form.is_featured" class="rounded border-slate-300"> Featured</label>
            </div>

            <div class="mt-5 flex gap-2">
                <button wire:click="save" class="rounded-lg bg-brand-600 px-5 py-2 text-sm text-white font-medium">Save product</button>
                <button wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Cancel</button>
            </div>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Product</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Category</th>
                <th scope="col" class="text-right px-5 py-2.5 font-medium">Price</th>
                <th scope="col" class="text-right px-5 py-2.5 font-medium">Stock</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                <th scope="col" class="px-5 py-2.5"></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($products as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3"><span class="font-medium text-slate-800">{{ $p->name }}</span><span class="block text-xs text-slate-400">{{ $p->sku }}</span></td>
                        <td class="px-5 py-3 text-slate-500">{{ $p->category->name ?? '—' }}</td>
                        <td class="px-5 py-3 text-right">₹{{ number_format($p->base_price, 2) }}</td>
                        <td class="px-5 py-3 text-right">{{ $p->stock }}</td>
                        <td class="px-5 py-3"><x-badge :color="$p->is_active ? 'green' : 'slate'">{{ $p->is_active ? 'Active' : 'Hidden' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <button wire:click="edit({{ $p->id }})" class="text-brand-700 hover:underline">Edit</button>
                            <button wire:click="toggleActive({{ $p->id }})" class="ml-3 text-slate-400 hover:text-slate-700">{{ $p->is_active ? 'Hide' : 'Show' }}</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
