<div class="mx-auto max-w-3xl px-4 py-12">
    <nav class="text-sm text-slate-500 mb-3" aria-label="Breadcrumb">
        <a href="{{ url('/') }}" class="hover:text-brand-700">Home</a> / <span class="text-slate-700">{{ $page->title }}</span>
    </nav>
    <h1 class="text-3xl font-bold text-slate-900">{{ $page->title }}</h1>
    <div class="prose prose-slate max-w-none mt-6">{!! $page->body !!}</div>
</div>
