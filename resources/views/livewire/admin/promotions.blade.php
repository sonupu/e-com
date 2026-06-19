<div>
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-500">Discount codes and campaign offers.</p>
        <button wire:click="create" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">+ New promotion</button>
    </div>

    @if ($showForm)
        <div class="rounded-xl border border-brand-200 bg-white p-5 mb-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div><label class="block text-xs text-slate-500 mb-1">Name</label><input type="text" wire:model="form.name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@error('form.name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="block text-xs text-slate-500 mb-1">Code</label><input type="text" wire:model="form.code" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@error('form.code')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror</div>
            <div><label class="block text-xs text-slate-500 mb-1">Type</label><select wire:model="form.type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="percent">Percent</option><option value="fixed">Fixed ₹</option></select></div>
            <div><label class="block text-xs text-slate-500 mb-1">Value</label><input type="number" step="0.01" wire:model="form.value" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs text-slate-500 mb-1">Min order ₹</label><input type="number" step="0.01" wire:model="form.min_order" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs text-slate-500 mb-1">Starts</label><input type="date" wire:model="form.starts_at" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <div><label class="block text-xs text-slate-500 mb-1">Ends</label><input type="date" wire:model="form.ends_at" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></div>
            <label class="flex items-center gap-2 text-sm mt-6"><input type="checkbox" wire:model="form.is_active" class="rounded border-slate-300"> Active</label>
            <div class="sm:col-span-2 lg:col-span-4 flex gap-2">
                <button wire:click="save" class="rounded-lg bg-brand-600 px-5 py-2 text-sm text-white font-medium">Save</button>
                <button wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-5 py-2 text-sm">Cancel</button>
            </div>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Promotion</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Code</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Discount</th>
                <th scope="col" class="text-left px-5 py-2.5 font-medium">Status</th>
                <th scope="col" class="px-5 py-2.5"></th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($promotions as $promo)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-slate-800">{{ $promo->name }}</td>
                        <td class="px-5 py-3 font-mono text-xs">{{ $promo->code }}</td>
                        <td class="px-5 py-3">{{ $promo->type === 'percent' ? $promo->value.'%' : '₹'.number_format($promo->value, 2) }}</td>
                        <td class="px-5 py-3"><x-badge :color="$promo->is_active ? 'green' : 'slate'">{{ $promo->is_active ? 'Active' : 'Inactive' }}</x-badge></td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <button wire:click="edit({{ $promo->id }})" class="text-brand-700 hover:underline">Edit</button>
                            <button wire:click="toggle({{ $promo->id }})" class="ml-3 text-slate-400 hover:text-slate-700">Toggle</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500 text-sm">No promotions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
