<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard' }} · PU</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased font-sans">
    <a href="#main" class="skip-link">Skip to main content</a>

    @php
        $user = auth()->user();
        $nav = \App\Support\PanelNav::for($user);
        $panelTitle = $nav['title'];
    @endphp

    <div class="flex min-h-screen">
        <aside class="w-64 bg-brand-950 text-brand-100 flex flex-col shrink-0 hidden lg:flex">
            <a href="{{ url('/') }}" class="flex items-center gap-2 px-5 h-16 border-b border-white/10">
                <span class="grid place-items-center w-8 h-8 rounded-lg bg-brand-600 text-white font-bold">S</span>
                <span class="text-lg font-bold text-white">PU</span>
            </a>
            <div class="px-5 py-3 text-xs uppercase tracking-wide text-brand-300/70">{{ $panelTitle }}</div>
            <nav class="flex-1 px-3 space-y-1 overflow-y-auto" aria-label="Dashboard">
                @foreach ($nav['links'] as $link)
                    @php($active = request()->fullUrlIs(url($link['href']).'*') || request()->url() === url($link['href']))
                    <a href="{{ url($link['href']) }}"
                       @class([
                           'flex items-center gap-3 rounded-lg px-3 py-2 text-sm',
                           'bg-brand-600 text-white' => $active,
                           'text-brand-100 hover:bg-white/10' => ! $active,
                       ])>
                        <span aria-hidden="true">{{ $link['icon'] }}</span>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="border-t border-white/10 p-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left rounded-lg px-3 py-2 text-sm text-brand-200 hover:bg-white/10">↩ Logout</button>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 h-16 flex items-center gap-4 px-6 sticky top-0 z-30">
                <h1 class="text-lg font-semibold text-slate-900">{{ $header ?? $title ?? 'Dashboard' }}</h1>
                <div class="ml-auto flex items-center gap-4 text-sm">
                    <span class="text-slate-500">{{ $user->name }}</span>
                    <span class="grid place-items-center w-9 h-9 rounded-full bg-brand-100 text-brand-700 font-semibold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                </div>
            </header>

            <main id="main" class="flex-1 p-6">
                @if (session('status'))
                    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm" role="status">
                        {{ session('status') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
