<div>
    <div class="flex justify-between items-center mb-4">
        <p class="text-sm text-slate-500">Manage your saved shipping & billing addresses.</p>
        <button wire:click="create" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">+ Add address</button>
    </div>

    @if ($showForm)
        <div class="rounded-xl border border-brand-200 bg-white p-5 mb-6">
            <h3 class="font-semibold text-slate-900 mb-3">{{ $editingId ? 'Edit' : 'New' }} address</h3>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach (['label' => 'Label', 'name' => 'Full name', 'phone' => 'Phone', 'line1' => 'Address line 1', 'line2' => 'Address line 2', 'city' => 'City', 'state' => 'State', 'pincode' => 'Pincode', 'country' => 'Country'] as $k => $label)
                    <div class="{{ in_array($k, ['line1','line2']) ? 'sm:col-span-2' : '' }}">
                        <label class="block text-xs text-slate-500 mb-1">{{ $label }}</label>
                        <input type="text" wire:model="form.{{ $k }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('form.'.$k) <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
            <label class="flex items-center gap-2 text-sm mt-3"><input type="checkbox" wire:model="form.is_default" class="rounded border-slate-300"> Set as default</label>
            <div class="mt-4 flex gap-2">
                <button wire:click="save" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium">Save</button>
                <button wire:click="$set('showForm', false)" class="rounded-lg border border-slate-300 px-4 py-2 text-sm">Cancel</button>
            </div>
        </div>
    @endif

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($addresses as $addr)
            <div class="rounded-xl border border-slate-200 bg-white p-4" wire:key="addr-{{ $addr->id }}">
                <div class="flex items-center justify-between">
                    <span class="font-medium text-slate-800">{{ $addr->label }}</span>
                    @if ($addr->is_default) <x-badge color="brand">Default</x-badge> @endif
                </div>
                <p class="text-sm text-slate-600 mt-1">{{ $addr->name }} · {{ $addr->phone }}</p>
                <p class="text-sm text-slate-500 mt-1">{{ $addr->formatted() }}</p>
                <div class="mt-3 flex gap-3 text-sm">
                    <button wire:click="edit({{ $addr->id }})" class="text-brand-700 hover:underline">Edit</button>
                    <button wire:click="delete({{ $addr->id }})" class="text-slate-400 hover:text-red-600">Delete</button>
                </div>
            </div>
        @empty
            <p class="text-slate-500 text-sm">No saved addresses yet.</p>
        @endforelse
    </div>
</div>
