<div>
    <h1 class="text-xl font-bold text-slate-900">Sign in to your account</h1>
    <p class="text-sm text-slate-500 mt-1">Access your dashboard, pricing and orders.</p>

    <form wire:submit="login" class="mt-6 space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input id="email" type="email" wire:model="email" autocomplete="email" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input id="password" type="password" wire:model="password" autocomplete="current-password" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
            @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" wire:model="remember" class="rounded border-slate-300"> Remember me
        </label>
        <button type="submit"
                class="w-full rounded-lg bg-brand-600 py-2.5 text-white font-medium hover:bg-brand-700">
            <span wire:loading.remove wire:target="login">Sign in</span>
            <span wire:loading wire:target="login">Signing in…</span>
        </button>
    </form>

    <p class="text-sm text-slate-500 mt-6 text-center">
        New here? <a href="{{ route('register') }}" class="text-brand-700 font-medium hover:underline">Create an account</a>
    </p>

    <div class="mt-6 rounded-lg bg-slate-50 border border-slate-200 p-3 text-xs text-slate-500">
        <p class="font-medium text-slate-600 mb-1">Demo logins (password: <code>password</code>)</p>
        <p>admin@PU.test · dealer@PU.test · distributor@PU.test · customer@PU.test</p>
    </div>
</div>
