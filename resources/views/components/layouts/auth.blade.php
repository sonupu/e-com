<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Sign in' }} · PU</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-950 to-brand-700 text-slate-800 antialiased font-sans grid place-items-center p-4">
    <div class="w-full max-w-md">
        <a href="{{ url('/') }}" class="flex items-center justify-center gap-2 mb-6 text-white">
            <span class="grid place-items-center w-10 h-10 rounded-lg bg-white/15 font-bold">S</span>
            <span class="text-2xl font-bold">PU</span>
        </a>
        <div class="bg-white rounded-2xl shadow-xl p-8">
            {{ $slot }}
        </div>
        <p class="text-center text-brand-100/70 text-xs mt-6">DPDP 2023 · GDPR-ready · Secure authentication with rate limiting</p>
    </div>
    @livewireScripts
</body>
</html>
