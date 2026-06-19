<div>
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-500">Organise the product catalog.</p>
        <button wire:click="create" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">+ New category</button>
    </div>

    @if ($showForm)
        <div class="rounded-xl border border-brand-200 bg-white p-5 mb-6 grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Name</label>
                <input type="text" wire:model="form.name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('form.name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Parent (optional)</label>
                <select wire:model="form.parent_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">None (top level)</option>
                    @foreach ($parents as $p) @if ($p->id !== $editingId) <option value="{{ $p->id }}">{{ $p->name }}</option> @endif @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Description</label>
                <input type="text" wire:model="form.description" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="form.is_active" class="rounded border-slate-300"> Active</label>
                <div class="flex items-center gap-2"><label class="text-xs text-slate-500">Sort</label><input type="number" wire:model="form.sort_order" class="w-20 rounded-lg border border-slate-300 px-2 py-1.5 text-sm"></div>
            </div>
            <div class="sm:col-span-2 flex gap-2">
                <button wire:click="save" class="rounded-lg bg-brand-600 px-5 py-2 text-sm text-white font-medium">Save</button>
                <button wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Cancel</button>
            </div>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Category</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Slug</th>
                <th scope="col" class="text-right px-5 py-2.5 font-medium">Products</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                <th scope="col" class="px-5 py-2.5"></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($categories as $cat)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-slate-800">{{ $cat->name }}</td>
                        <td class="px-5 py-3 text-slate-400 font-mono text-xs">{{ $cat->slug }}</td>
                        <td class="px-5 py-3 text-right">{{ $cat->products_count }}</td>
                        <td class="px-5 py-3"><x-badge :color="$cat->is_active ? 'green' : 'slate'">{{ $cat->is_active ? 'Active' : 'Hidden' }}</x-badge></td>
                        <td class="px-5 py-3 text-right"><button wire:click="edit({{ $cat->id }})" class="text-brand-700 hover:underline">Edit</button></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
