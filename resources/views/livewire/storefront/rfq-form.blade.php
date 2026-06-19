<div class="mx-auto max-w-4xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Request for Quote (RFQ)</h1>
    <p class="text-slate-500 mt-1">Tell us what you need and target quantities. We'll respond with pricing and quote validity.</p>

    <form wire:submit="submit" class="mt-6 space-y-6">
        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Items</h2>
            <div class="space-y-3">
                @foreach ($items as $i => $item)
                    <div class="grid grid-cols-12 gap-3 items-start" wire:key="item-{{ $i }}">
                        <div class="col-span-12 sm:col-span-6">
                            <label class="block text-xs text-slate-500 mb-1">Product / description</label>
                            <input type="text" wire:model="items.{{ $i }}.name" placeholder="e.g. Cordless Drill 18V"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error("items.$i.name") <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="col-span-5 sm:col-span-2">
                            <label class="block text-xs text-slate-500 mb-1">Qty</label>
                            <input type="number" min="1" wire:model="items.{{ $i }}.quantity"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            @error("items.$i.quantity") <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="col-span-5 sm:col-span-3">
                            <label class="block text-xs text-slate-500 mb-1">Target price (₹, optional)</label>
                            <input type="number" step="0.01" min="0" wire:model="items.{{ $i }}.target_price"
                                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        </div>
                        <div class="col-span-2 sm:col-span-1 flex items-end h-full">
                            <button type="button" wire:click="removeRow({{ $i }})"
                                    class="mt-5 text-slate-400 hover:text-red-600" aria-label="Remove item">✕</button>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" wire:click="addRow" class="mt-3 text-sm text-brand-700 font-medium hover:underline">+ Add another item</button>
        </section>

        @guest
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="font-semibold text-slate-900 mb-3">Your contact details</h2>
                <div class="grid sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Name</label>
                        <input type="text" wire:model="contact_name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('contact_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Email</label>
                        <input type="email" wire:model="contact_email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('contact_email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs text-slate-500 mb-1">Phone</label>
                        <input type="text" wire:model="contact_phone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('contact_phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>
        @endguest

        <section class="rounded-xl border border-slate-200 bg-white p-5">
            <label class="block font-semibold text-slate-900 mb-2">Additional notes</label>
            <textarea wire:model="notes" rows="3" placeholder="Delivery timelines, specifications, GST details…"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
        </section>

        <button type="submit" class="rounded-lg bg-brand-600 px-6 py-2.5 text-white font-medium hover:bg-brand-700">
            Submit quote request
        </button>
    </form>
</div>
