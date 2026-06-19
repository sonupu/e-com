@props(['product', 'tier' => 'retail'])

@php
    $price = $product->priceFor($tier, 1);
    $mrp = (float) $product->mrp;
    $off = $mrp > $price ? round(($mrp - $price) / $mrp * 100) : 0;
@endphp

<div class="group bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-md transition flex flex-col">
    <a href="{{ url('/p/'.$product->slug) }}" class="block aspect-square bg-slate-100 grid place-items-center text-slate-300 text-5xl">
        @if ($img = $product->primaryImage())
            <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
            <span aria-hidden="true">📦</span>
        @endif
    </a>
    <div class="p-4 flex flex-col flex-1">
        <span class="text-xs text-slate-400">{{ $product->brand }}</span>
        <a href="{{ url('/p/'.$product->slug) }}" class="font-medium text-slate-800 hover:text-brand-700 line-clamp-2 mt-0.5">
            {{ $product->name }}
        </a>
        <div class="mt-2 flex items-baseline gap-2">
            <span class="text-lg font-bold text-slate-900">₹{{ number_format($price, 2) }}</span>
            @if ($off > 0)
                <span class="text-xs text-slate-400 line-through">₹{{ number_format($mrp, 2) }}</span>
                <span class="text-xs font-semibold text-green-600">{{ $off }}% off</span>
            @endif
        </div>
        @if ($tier !== 'retail')
            <span class="mt-0.5 text-[11px] text-brand-700 font-medium uppercase">{{ $tier }} price</span>
        @endif
        <div class="mt-3 mt-auto">
            <livewire:storefront.add-to-cart :product-id="$product->id" :key="'card-'.$product->id" />
        </div>
    </div>
</div>
