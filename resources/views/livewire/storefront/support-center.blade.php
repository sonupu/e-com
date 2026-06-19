<div class="mx-auto max-w-4xl px-4 py-12">
    <h1 class="text-3xl font-bold text-slate-900">Support Centre</h1>
    <p class="text-slate-500 mt-1">Find answers, raise a ticket, or talk to our team.</p>

    <div class="mt-8 grid sm:grid-cols-3 gap-4">
        <a href="{{ url('/rfq') }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:shadow-md">
            <div class="text-2xl">✎</div><h2 class="mt-2 font-semibold">Request a quote</h2><p class="text-sm text-slate-500">Bulk & dealer pricing</p>
        </a>
        @auth
            <a href="{{ url('/account/tickets') }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:shadow-md">
                <div class="text-2xl">☏</div><h2 class="mt-2 font-semibold">My tickets</h2><p class="text-sm text-slate-500">Track support requests</p>
            </a>
        @else
            <a href="{{ route('login') }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:shadow-md">
                <div class="text-2xl">☏</div><h2 class="mt-2 font-semibold">Raise a ticket</h2><p class="text-sm text-slate-500">Login to create one</p>
            </a>
        @endauth
        <a href="{{ url('/page/contact') }}" class="rounded-xl border border-slate-200 bg-white p-5 hover:shadow-md">
            <div class="text-2xl">☎</div><h2 class="mt-2 font-semibold">Contact us</h2><p class="text-sm text-slate-500">Phone & email</p>
        </a>
    </div>

    @if ($faq)
        <div class="mt-10">
            <h2 class="text-xl font-bold text-slate-900 mb-3">Frequently asked questions</h2>
            <div class="prose prose-slate max-w-none rounded-xl border border-slate-200 bg-white p-6">{!! $faq->body !!}</div>
        </div>
    @endif
</div>
