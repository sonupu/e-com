<div>
    @if ($items->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">
            Your wishlist is empty. <a href="{{ url('/') }}" class="text-brand-700">Browse products →</a>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($items as $item)
                @if ($item->product)
                    <div class="rounded-xl border border-slate-200 bg-white p-4 flex flex-col" wire:key="wl-{{ $item->id }}">
                        <a href="{{ url('/p/'.$item->product->slug) }}" class="font-medium text-slate-800 hover:text-brand-700">{{ $item->product->name }}</a>
                        <span class="text-sm text-slate-500">{{ $item->product->brand }}</span>
                        <span class="mt-1 text-lg font-bold text-brand-700">₹{{ number_format($item->product->priceFor($tier, 1), 2) }}</span>
                        <div class="mt-3 mt-auto flex gap-2">
                            <button wire:click="moveToCart({{ $item->product_id }}, {{ $item->id }})" class="flex-1 rounded-lg bg-brand-600 px-3 py-2 text-sm text-white">Add to cart</button>
                            <button wire:click="remove({{ $item->id }})" class="rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-500 hover:text-red-600">Remove</button>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>
    @endif
</div>
