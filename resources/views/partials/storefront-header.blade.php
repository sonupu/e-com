<header class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <div class="bg-brand-800 text-brand-50 text-xs">
        <div class="mx-auto max-w-7xl px-4 py-1.5 flex items-center justify-between">
            <span>GST-compliant invoicing · Pan-India logistics · Dealer & Distributor pricing</span>
            <nav class="hidden sm:flex gap-4" aria-label="Utility">
                <a href="{{ url('/page/about-us') }}" class="hover:underline">About</a>
                <a href="{{ url('/support') }}" class="hover:underline">Support</a>
                <a href="{{ url('/page/contact') }}" class="hover:underline">Contact</a>
            </nav>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-3 flex items-center gap-6">
        <a href="{{ url('/') }}" class="flex items-center gap-2 shrink-0" aria-label="PU home">
            <span class="grid place-items-center w-9 h-9 rounded-lg bg-brand-600 text-white font-bold">S</span>
            <span class="text-xl font-bold text-brand-900">PU</span>
        </a>

        <form action="{{ url('/search') }}" method="GET" class="flex-1 max-w-xl hidden md:block" role="search">
            <label for="q" class="sr-only">Search products</label>
            <div class="relative">
                <input id="q" name="q" type="search" value="{{ request('q') }}"
                       placeholder="Search products, SKUs, categories…"
                       class="w-full rounded-lg border border-slate-300 pl-4 pr-10 py-2 text-sm focus:border-brand-500">
                <button type="submit" class="absolute right-2 top-1.5 text-slate-500" aria-label="Search">🔍</button>
            </div>
        </form>

        <nav class="flex items-center gap-4 ml-auto text-sm" aria-label="Account">
            <a href="{{ url('/compare') }}" class="hidden sm:inline text-slate-600 hover:text-brand-700">Compare</a>
            <livewire:storefront.cart-counter />
            @auth
                <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                   class="font-medium text-brand-700 hover:text-brand-900">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-slate-500 hover:text-slate-800">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="text-slate-600 hover:text-brand-700">Login</a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-brand-600 px-3 py-1.5 text-white font-medium hover:bg-brand-700">Register</a>
            @endauth
        </nav>
    </div>

    @php($navCategories = \App\Models\Category::query()->whereNull('parent_id')->where('is_active', true)->orderBy('sort_order')->take(8)->get())
    <div class="border-t border-slate-100 bg-slate-50">
        <nav class="mx-auto max-w-7xl px-4 flex gap-1 overflow-x-auto text-sm" aria-label="Categories">
            @foreach ($navCategories as $cat)
                <a href="{{ url('/c/'.$cat->slug) }}"
                   class="whitespace-nowrap px-3 py-2.5 text-slate-600 hover:text-brand-700 hover:bg-white border-b-2 border-transparent hover:border-brand-500">
                    {{ $cat->name }}
                </a>
            @endforeach
        </nav>
    </div>
</header>
