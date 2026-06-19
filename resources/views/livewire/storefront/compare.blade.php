<div class="mx-auto max-w-7xl px-4 py-8">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-900">Compare products</h1>
        @if ($products->isNotEmpty())
            <button wire:click="clear" class="text-sm text-slate-500 hover:text-red-600">Clear all</button>
        @endif
    </div>

    @if ($products->isEmpty())
        <div class="mt-8 rounded-xl border border-dashed border-slate-300 p-12 text-center text-slate-500">
            No products to compare. Add some from any product page.
            <div class="mt-3"><a href="{{ url('/') }}" class="text-brand-700 font-medium hover:underline">Browse catalog →</a></div>
        </div>
    @else
        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr>
                        <th scope="col" class="text-left p-3 w-40 text-slate-500 font-medium align-bottom">Attribute</th>
                        @foreach ($products as $p)
                            <th scope="col" class="p-3 text-left align-bottom min-w-48">
                                <div class="aspect-square bg-slate-100 rounded-lg grid place-items-center text-4xl mb-2">📦</div>
                                <a href="{{ url('/p/'.$p->slug) }}" class="font-semibold text-slate-800 hover:text-brand-700 block">{{ $p->name }}</a>
                                <button wire:click="remove({{ $p->id }})" class="text-xs text-slate-400 hover:text-red-600 mt-1">Remove</button>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <th scope="row" class="text-left p-3 font-medium text-slate-600 bg-slate-50">Brand</th>
                        @foreach ($products as $p) <td class="p-3">{{ $p->brand }}</td> @endforeach
                    </tr>
                    <tr>
                        <th scope="row" class="text-left p-3 font-medium text-slate-600 bg-slate-50">Price ({{ ucfirst($tier) }})</th>
                        @foreach ($products as $p) <td class="p-3 font-semibold text-brand-700">₹{{ number_format($p->priceFor($tier, 1), 2) }}</td> @endforeach
                    </tr>
                    @foreach ($specNames as $name)
                        <tr>
                            <th scope="row" class="text-left p-3 font-medium text-slate-600 bg-slate-50">{{ $name }}</th>
                            @foreach ($products as $p)
                                <td class="p-3">{{ optional($p->attributes->firstWhere('name', $name))->value ?? '—' }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                    <tr>
                        <td class="p-3 bg-slate-50"></td>
                        @foreach ($products as $p)
                            <td class="p-3"><livewire:storefront.add-to-cart :product-id="$p->id" :key="'cmp-'.$p->id" /></td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
</div>
