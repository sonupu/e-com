<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Shopping cart</h1>

    @if ($lines->isEmpty())
        <div class="mt-8 rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">
            Your cart is empty.
            <div class="mt-3"><a href="{{ url('/') }}" class="text-brand-700 font-medium hover:underline">Continue shopping →</a></div>
        </div>
    @else
        <div class="mt-6 grid lg:grid-cols-[1fr_320px] gap-8 items-start">
            <div class="rounded-xl border border-slate-200 bg-white divide-y divide-slate-100">
                @foreach ($lines as $line)
                    @php($p = $line['product'])
                    <div class="flex items-center gap-4 p-4" wire:key="line-{{ $p->id }}">
                        <div class="w-16 h-16 rounded-lg bg-slate-100 grid place-items-center text-2xl shrink-0">📦</div>
                        <div class="flex-1 min-w-0">
                            <a href="{{ url('/p/'.$p->slug) }}" class="font-medium text-slate-800 hover:text-brand-700 line-clamp-1">{{ $p->name }}</a>
                            <p class="text-xs text-slate-400">{{ $p->brand }} · ₹{{ number_format($line['unit_price'], 2) }} / {{ $p->unit }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <label class="sr-only" for="cq-{{ $p->id }}">Quantity for {{ $p->name }}</label>
                            <input id="cq-{{ $p->id }}" type="number" min="1" wire:model="qty.{{ $p->id }}"
                                   wire:change="updateQty({{ $p->id }})"
                                   class="w-20 rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                        </div>
                        <div class="w-24 text-right font-semibold text-slate-800">₹{{ number_format($line['line_total'], 2) }}</div>
                        <button wire:click="remove({{ $p->id }})" class="text-slate-400 hover:text-red-600" aria-label="Remove {{ $p->name }}">✕</button>
                    </div>
                @endforeach
            </div>

            <aside class="rounded-xl border border-slate-200 bg-white p-5">
                <h2 class="font-semibold text-slate-900">Order summary</h2>
                @if ($tier !== 'retail')
                    <p class="mt-1 text-xs text-brand-700 font-medium uppercase">{{ $tier }} pricing</p>
                @endif
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-slate-500">Subtotal</dt><dd>₹{{ number_format($totals['subtotal'], 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-slate-500">GST</dt><dd>₹{{ number_format($totals['tax_total'], 2) }}</dd></div>
                    <div class="flex justify-between border-t border-slate-100 pt-2 font-bold text-base"><dt>Total</dt><dd>₹{{ number_format($totals['grand_total'], 2) }}</dd></div>
                </dl>
                @auth
                    <a href="{{ url('/checkout') }}" class="mt-5 block text-center rounded-lg bg-brand-600 py-2.5 text-white font-medium hover:bg-brand-700">Proceed to checkout</a>
                @else
                    <a href="{{ route('login') }}" class="mt-5 block text-center rounded-lg bg-brand-600 py-2.5 text-white font-medium hover:bg-brand-700">Login to checkout</a>
                @endauth
                <a href="{{ url('/rfq') }}" class="mt-2 block text-center rounded-lg border border-slate-300 py-2.5 text-slate-600 text-sm hover:bg-slate-50">Request a quote instead</a>
            </aside>
        </div>
    @endif
</div>
