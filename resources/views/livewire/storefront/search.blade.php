<div class="mx-auto max-w-7xl px-4 py-8">
    <h1 class="text-2xl font-bold text-slate-900">Search</h1>
    <div class="mt-4 max-w-xl">
        <label for="sq" class="sr-only">Search products</label>
        <input id="sq" type="search" wire:model.live.debounce.400ms="q" placeholder="Search products, SKUs, brands…"
               class="w-full rounded-lg border border-slate-300 px-4 py-2.5 text-sm focus:border-brand-500">
    </div>

    <p class="mt-4 text-sm text-slate-500">{{ $products->total() }} results @if($q) for “{{ $q }}” @endif</p>

    @if ($products->isEmpty())
        <div class="mt-6 rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">No products found.</div>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($products as $product)
                <x-product-card :product="$product" :tier="$tier" :key="$product->id" />
            @endforeach
        </div>
        <div class="mt-8">{{ $products->links() }}</div>
    @endif
</div>
