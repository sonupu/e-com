<div class="mx-auto max-w-7xl px-4 py-8">
    <nav class="text-sm text-slate-500 mb-3" aria-label="Breadcrumb">
        <a href="{{ url('/') }}" class="hover:text-brand-700">Home</a> / <span class="text-slate-700">{{ $category->name }}</span>
    </nav>
    <h1 class="text-2xl font-bold text-slate-900">{{ $category->name }}</h1>
    <p class="text-slate-500 mt-1">{{ $category->description }}</p>

    <div class="mt-6 grid lg:grid-cols-[220px_1fr] gap-8">
        <!-- Filters -->
        <aside class="space-y-6">
            <div>
                <label for="search" class="block text-sm font-semibold text-slate-700 mb-2">Search in category</label>
                <input id="search" type="search" wire:model.live.debounce.400ms="search" placeholder="Name or SKU"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            @if ($brands->isNotEmpty())
                <div>
                    <h2 class="text-sm font-semibold text-slate-700 mb-2">Brand</h2>
                    <div class="space-y-1.5">
                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="radio" wire:model.live="brand" value="" class="border-slate-300"> All brands
                        </label>
                        @foreach ($brands as $b)
                            <label class="flex items-center gap-2 text-sm text-slate-600">
                                <input type="radio" wire:model.live="brand" value="{{ $b }}" class="border-slate-300"> {{ $b }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>

        <!-- Products -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm text-slate-500">{{ $products->total() }} products</span>
                <label class="text-sm flex items-center gap-2">
                    <span class="text-slate-500">Sort</span>
                    <select wire:model.live="sort" class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                        <option value="featured">Featured</option>
                        <option value="price_asc">Price: low to high</option>
                        <option value="price_desc">Price: high to low</option>
                        <option value="newest">Newest</option>
                    </select>
                </label>
            </div>

            @if ($products->isEmpty())
                <div class="rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">No products match your filters.</div>
            @else
                <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :tier="$tier" :key="$product->id" />
                    @endforeach
                </div>
                <div class="mt-8">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</div>
