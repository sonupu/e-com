<x-layouts.app title="Blog — PU">
    <div class="mx-auto max-w-4xl px-4 py-12">
        <h1 class="text-3xl font-bold text-slate-900">Blog & Resources</h1>
        <p class="text-slate-500 mt-2">Industry insights, product guides and procurement tips.</p>
        <div class="mt-8 grid sm:grid-cols-2 gap-5">
            @foreach (['Choosing the right power tools for your trade', 'A buyer guide to industrial fasteners', 'Understanding GST on B2B procurement', 'How dealer pricing tiers work'] as $i => $title)
                <article class="rounded-xl border border-slate-200 bg-white overflow-hidden">
                    <div class="aspect-video bg-gradient-to-br from-brand-100 to-brand-50 grid place-items-center text-4xl">📰</div>
                    <div class="p-5">
                        <h2 class="font-semibold text-slate-800">{{ $title }}</h2>
                        <p class="text-sm text-slate-500 mt-1">Coming soon — full content management is part of the CMS module.</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</x-layouts.app>
