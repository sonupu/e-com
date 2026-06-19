<a href="{{ url('/cart') }}" class="relative inline-flex items-center text-slate-600 hover:text-brand-700" aria-label="Cart with {{ $count }} items">
    <span class="text-lg" aria-hidden="true">🛒</span>
    @if ($count > 0)
        <span class="absolute -top-2 -right-2 grid place-items-center min-w-5 h-5 px-1 rounded-full bg-brand-600 text-white text-[10px] font-bold">{{ $count }}</span>
    @endif
</a>
