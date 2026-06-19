<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PU — B2B Commerce' }}</title>
    <meta name="description" content="{{ $description ?? 'PU B2B commerce platform — products, dealer pricing, RFQ and procurement.' }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased font-sans flex flex-col">
    <a href="#main" class="skip-link">Skip to main content</a>

    @include('partials.storefront-header')

    <main id="main" class="flex-1">
        @if (session('status'))
            <div class="mx-auto max-w-7xl px-4 mt-4">
                <div class="rounded-lg bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm" role="status">
                    {{ session('status') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    @include('partials.storefront-footer')

    @livewireScripts
</body>
</html>
