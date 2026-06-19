<div class="max-w-2xl">
    <p class="text-sm text-slate-500 mb-4">Register a new dealer under your territory. They'll receive a temporary password.</p>

    @if ($tempPassword)
        <div class="rounded-lg bg-green-50 border border-green-200 p-4 mb-6 text-sm">
            <p class="font-medium text-green-800">Dealer created. Share these credentials securely:</p>
            <p class="mt-1 text-green-700">Temporary password: <code class="bg-white px-2 py-0.5 rounded font-mono">{{ $tempPassword }}</code></p>
        </div>
    @endif

    <div class="rounded-xl border border-slate-200 bg-white p-5 space-y-3">
        <div class="grid sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-xs text-slate-500 mb-1">Contact name</label>
                <input type="text" wire:model="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Email</label>
                <input type="email" wire:model="email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Company name</label>
                <input type="text" wire:model="company_name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('company_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Phone</label>
                <input type="text" wire:model="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">GSTIN</label>
                <input type="text" wire:model="gstin" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Price tier</label>
                <select wire:model="price_tier" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="silver">Silver</option><option value="gold">Gold</option><option value="platinum">Platinum</option>
                </select>
            </div>
        </div>
        <button wire:click="onboard" class="rounded-lg bg-brand-600 px-5 py-2.5 text-sm text-white font-medium hover:bg-brand-700">Onboard dealer</button>
    </div>
</div>
