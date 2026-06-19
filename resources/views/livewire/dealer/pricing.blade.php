<div>
    <div class="flex items-center justify-between gap-3 mb-4">
        <p class="text-sm text-slate-500">Your <span class="font-semibold uppercase text-brand-700">{{ $tier }}</span> tier pricing with volume breaks.</p>
        <input type="search" wire:model.live.debounce.400ms="search" placeholder="Search products…" class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-64">
    </div>

    <div class="rounded-xl border border-slate-200 bg-white overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">Product</th>
                    <th scope="col" class="text-left px-5 py-2.5 font-medium">SKU</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">MRP</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">1+</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">25+</th>
                    <th scope="col" class="text-right px-5 py-2.5 font-medium">100+</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($products as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-3"><a href="{{ url('/p/'.$p->slug) }}" class="font-medium text-slate-800 hover:text-brand-700">{{ $p->name }}</a></td>
                        <td class="px-5 py-3 text-slate-500">{{ $p->sku }}</td>
                        <td class="px-5 py-3 text-right text-slate-400 line-through">₹{{ number_format($p->mrp, 2) }}</td>
                        <td class="px-5 py-3 text-right font-semibold text-brand-700">₹{{ number_format($p->priceFor($tier, 1), 2) }}</td>
                        <td class="px-5 py-3 text-right">₹{{ number_format($p->priceFor($tier, 25), 2) }}</td>
                        <td class="px-5 py-3 text-right">₹{{ number_format($p->priceFor($tier, 100), 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
