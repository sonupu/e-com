<div class="mx-auto max-w-7xl px-4 py-8">
    <nav class="text-sm text-slate-500 mb-4" aria-label="Breadcrumb">
        <a href="{{ url('/') }}" class="hover:text-brand-700">Home</a> /
        <a href="{{ url('/c/'.$product->category->slug) }}" class="hover:text-brand-700">{{ $product->category->name }}</a> /
        <span class="text-slate-700">{{ $product->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-2 gap-10">
        <!-- Media -->
        <div class="rounded-2xl bg-slate-100 aspect-square grid place-items-center text-slate-300 text-7xl">
            @if ($img = $product->primaryImage())
                <img src="{{ $img }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-2xl">
            @else
                <span aria-hidden="true">📦</span>
            @endif
        </div>

        <!-- Info -->
        <div>
            <span class="text-sm text-slate-400">{{ $product->brand }} · SKU {{ $product->sku }}</span>
            <h1 class="mt-1 text-3xl font-bold text-slate-900">{{ $product->name }}</h1>
            <p class="mt-3 text-slate-600">{{ $product->short_description }}</p>

            <div class="mt-5 flex items-baseline gap-3">
                <span class="text-3xl font-bold text-brand-700">₹{{ number_format($unitPrice, 2) }}</span>
                @if ((float) $product->mrp > $unitPrice)
                    <span class="text-slate-400 line-through">₹{{ number_format($product->mrp, 2) }}</span>
                @endif
                <span class="text-sm text-slate-500">+ {{ rtrim(rtrim(number_format($product->tax_rate,2), '0'), '.') }}% GST</span>
            </div>
            @if ($tier !== 'retail')
                <p class="mt-1 text-sm text-brand-700 font-medium">{{ ucfirst($tier) }} tier price applied</p>
            @endif

            <p class="mt-2 text-sm {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ $product->stock > 0 ? 'In stock ('.$product->stock.' '.$product->unit.')' : 'Out of stock' }}
            </p>

            <!-- Add to cart -->
            <div class="mt-6 flex flex-wrap items-center gap-3">
                <label for="qty" class="text-sm text-slate-600">Qty</label>
                <input id="qty" type="number" min="1" wire:model.live="quantity"
                       class="w-24 rounded-lg border border-slate-300 px-3 py-2.5 text-sm">
                <button wire:click="addToCart"
                        class="rounded-lg bg-brand-600 px-6 py-2.5 text-white font-medium hover:bg-brand-700">Add to cart</button>
                <button wire:click="addToWishlist"
                        class="rounded-lg border border-slate-300 px-4 py-2.5 text-slate-600 hover:bg-slate-50">♥ Wishlist</button>
                <button wire:click="addToCompare"
                        class="rounded-lg border border-slate-300 px-4 py-2.5 text-slate-600 hover:bg-slate-50">⇄ Compare</button>
            </div>
            <a href="{{ url('/rfq?product='.$product->id) }}" class="mt-3 inline-block text-sm text-brand-700 font-medium hover:underline">Need bulk pricing? Request a quote →</a>

            <!-- Tier / bulk pricing table -->
            <div class="mt-8">
                <h2 class="text-sm font-semibold text-slate-700 mb-2">Volume & tier pricing</h2>
                <div class="overflow-hidden rounded-lg border border-slate-200">
                    <table class="w-full text-sm">
                        <caption class="sr-only">Pricing by tier and quantity</caption>
                        <thead class="bg-slate-50 text-slate-500">
                            <tr>
                                <th scope="col" class="text-left px-3 py-2 font-medium">Tier</th>
                                <th scope="col" class="text-right px-3 py-2 font-medium">1+</th>
                                <th scope="col" class="text-right px-3 py-2 font-medium">25+</th>
                                <th scope="col" class="text-right px-3 py-2 font-medium">100+</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach (['retail','silver','gold','platinum'] as $t)
                                <tr class="{{ $t === $tier ? 'bg-brand-50' : '' }}">
                                    <th scope="row" class="text-left px-3 py-2 font-medium text-slate-700 capitalize">{{ $t }}</th>
                                    <td class="text-right px-3 py-2">₹{{ number_format($product->priceFor($t, 1), 2) }}</td>
                                    <td class="text-right px-3 py-2">₹{{ number_format($product->priceFor($t, 25), 2) }}</td>
                                    <td class="text-right px-3 py-2">₹{{ number_format($product->priceFor($t, 100), 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @guest <p class="mt-2 text-xs text-slate-400">Log in as a dealer/distributor to checkout at your tier.</p> @endguest
            </div>
        </div>
    </div>

    <!-- Description & specs -->
    <div class="mt-12 grid lg:grid-cols-2 gap-10">
        <div>
            <h2 class="text-lg font-semibold text-slate-900 mb-3">Description</h2>
            <div class="prose prose-sm max-w-none text-slate-600">{!! $product->description !!}</div>
        </div>
        @if ($product->attributes->isNotEmpty())
            <div>
                <h2 class="text-lg font-semibold text-slate-900 mb-3">Specifications</h2>
                <div class="overflow-hidden rounded-lg border border-slate-200">
                    <table class="w-full text-sm">
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($product->attributes as $attr)
                                <tr>
                                    <th scope="row" class="text-left px-4 py-2.5 font-medium text-slate-600 bg-slate-50 w-1/2">{{ $attr->name }}</th>
                                    <td class="px-4 py-2.5 text-slate-700">{{ $attr->value }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    @if ($related->isNotEmpty())
        <div class="mt-14">
            <h2 class="text-lg font-semibold text-slate-900 mb-4">Related products</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $r)
                    <x-product-card :product="$r" :tier="$tier" :key="'rel-'.$r->id" />
                @endforeach
            </div>
        </div>
    @endif
</div>
