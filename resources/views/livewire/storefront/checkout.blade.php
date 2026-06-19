<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Checkout</h1>

    <div class="mt-6 grid lg:grid-cols-[1fr_340px] gap-8 items-start">
        <div class="space-y-6">
            <!-- Addresses -->
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-900">Shipping address</h2>
                    <button wire:click="$toggle('addingAddress')" class="text-sm text-brand-700 hover:underline">+ New address</button>
                </div>

                @if ($addingAddress)
                    <div class="mt-4 grid sm:grid-cols-2 gap-3">
                        @foreach (['name' => 'Full name', 'phone' => 'Phone', 'line1' => 'Address line 1', 'line2' => 'Address line 2', 'city' => 'City', 'state' => 'State', 'pincode' => 'Pincode'] as $k => $label)
                            <div class="{{ in_array($k, ['line1','line2']) ? 'sm:col-span-2' : '' }}">
                                <label class="block text-xs text-slate-500 mb-1">{{ $label }}</label>
                                <input type="text" wire:model="newAddress.{{ $k }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                @error('newAddress.'.$k) <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        @endforeach
                        <div class="sm:col-span-2">
                            <button wire:click="saveAddress" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white font-medium hover:bg-brand-700">Save address</button>
                        </div>
                    </div>
                @endif

                @if ($addresses->isEmpty() && ! $addingAddress)
                    <p class="mt-3 text-sm text-slate-500">No saved addresses. Add one to continue.</p>
                @endif

                <div class="mt-4 grid sm:grid-cols-2 gap-3">
                    @foreach ($addresses as $addr)
                        <label class="rounded-lg border p-3 text-sm cursor-pointer {{ $shipping_address_id === $addr->id ? 'border-brand-500 bg-brand-50' : 'border-slate-200' }}">
                            <input type="radio" wire:model.live="shipping_address_id" value="{{ $addr->id }}" class="sr-only">
                            <span class="font-medium text-slate-800">{{ $addr->label }} · {{ $addr->name }}</span>
                            <span class="block text-slate-500 mt-0.5">{{ $addr->formatted() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('shipping_address_id') <p class="text-red-600 text-xs mt-2">{{ $message }}</p> @enderror
            </section>

            <!-- Payment -->
            <section class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="font-semibold text-slate-900">Payment method</h2>
                <div class="mt-3 space-y-2">
                    @php($methods = ['razorpay' => 'Razorpay (tokenized)', 'payu' => 'PayU', 'cod' => 'Cash on Delivery'])
                    @if ($creditAvailable > 0) @php($methods['credit'] = 'On Credit (₹'.number_format($creditAvailable, 2).' available)') @endif
                    @foreach ($methods as $val => $label)
                        <label class="flex items-center gap-3 rounded-lg border p-3 text-sm cursor-pointer {{ $payment_method === $val ? 'border-brand-500 bg-brand-50' : 'border-slate-200' }}">
                            <input type="radio" wire:model.live="payment_method" value="{{ $val }}"> {{ $label }}
                        </label>
                    @endforeach
                </div>
                <div class="mt-4">
                    <label class="block text-xs text-slate-500 mb-1">Order notes (optional)</label>
                    <textarea wire:model="notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
            </section>
        </div>

        <aside class="rounded-xl border border-slate-200 bg-white p-5">
            <h2 class="font-semibold text-slate-900">Your order</h2>
            <ul class="mt-3 space-y-2 text-sm max-h-64 overflow-y-auto">
                @foreach ($lines as $line)
                    <li class="flex justify-between gap-2">
                        <span class="text-slate-600 line-clamp-1">{{ $line['quantity'] }} × {{ $line['product']->name }}</span>
                        <span class="shrink-0">₹{{ number_format($line['line_total'], 2) }}</span>
                    </li>
                @endforeach
            </ul>
            <dl class="mt-4 space-y-2 text-sm border-t border-slate-100 pt-3">
                <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd>₹{{ number_format($totals['subtotal'], 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">GST</dt><dd>₹{{ number_format($totals['tax_total'], 2) }}</dd></div>
                <div class="flex justify-between font-bold text-base border-t border-slate-100 pt-2"><dt>Total</dt><dd>₹{{ number_format($totals['grand_total'], 2) }}</dd></div>
            </dl>
            <button wire:click="placeOrder" wire:loading.attr="disabled"
                    class="mt-5 w-full rounded-lg bg-brand-600 py-2.5 text-white font-medium hover:bg-brand-700 disabled:opacity-60">
                <span wire:loading.remove wire:target="placeOrder">Place order</span>
                <span wire:loading wire:target="placeOrder">Placing…</span>
            </button>
            <p class="mt-2 text-xs text-slate-400 text-center">Tokenized payment · No card data stored</p>
        </aside>
    </div>
</div>
