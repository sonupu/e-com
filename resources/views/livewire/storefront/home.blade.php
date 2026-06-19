<div>
    <!-- Hero -->
    <section class="bg-gradient-to-br from-brand-900 to-brand-700 text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 grid lg:grid-cols-2 gap-8 items-center">
            <div>
                <span class="inline-block rounded-full bg-white/15 px-3 py-1 text-xs font-medium">B2B Commerce Platform</span>
                <h1 class="mt-4 text-4xl sm:text-5xl font-bold leading-tight">Procurement, pricing and orders — in one place.</h1>
                <p class="mt-4 text-brand-100/90 text-lg">Retail customers, dealers and distributors get tailored pricing, RFQ workflows, credit terms and pan-India fulfillment.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="#categories" class="rounded-lg bg-white text-brand-800 px-5 py-3 font-medium hover:bg-brand-50">Browse catalog</a>
                    <a href="{{ url('/rfq') }}" class="rounded-lg border border-white/40 px-5 py-3 font-medium hover:bg-white/10">Request a quote</a>
                </div>
            </div>
            <div class="hidden lg:grid grid-cols-2 gap-4">
                @foreach (['Tiered Pricing','RFQ & Approvals','Credit Terms','GST Invoicing'] as $f)
                    <div class="rounded-xl bg-white/10 backdrop-blur px-5 py-6 border border-white/15">
                        <div class="text-2xl">✓</div>
                        <div class="mt-2 font-semibold">{{ $f }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Categories -->
    <section id="categories" class="mx-auto max-w-7xl px-4 py-12">
        <h2 class="text-2xl font-bold text-slate-900">Shop by category</h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($categories as $cat)
                <a href="{{ url('/c/'.$cat->slug) }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:shadow-md hover:border-brand-300 transition">
                    <div class="text-3xl">🏷️</div>
                    <h3 class="mt-3 font-semibold text-slate-800">{{ $cat->name }}</h3>
                    <p class="text-sm text-slate-500">{{ $cat->products_count }} products</p>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured -->
    <section class="mx-auto max-w-7xl px-4 pb-16">
        <div class="flex items-end justify-between">
            <h2 class="text-2xl font-bold text-slate-900">Featured products</h2>
            @auth
                @if ($tier !== 'retail')
                    <span class="text-sm text-brand-700 font-medium">Showing your {{ ucfirst($tier) }} pricing</span>
                @endif
            @endauth
        </div>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($featured as $product)
                <x-product-card :product="$product" :tier="$tier" />
            @endforeach
        </div>
    </section>
</div>
