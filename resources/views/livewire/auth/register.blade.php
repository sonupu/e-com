<div>
    <h1 class="text-xl font-bold text-slate-900">Create your account</h1>
    <p class="text-sm text-slate-500 mt-1">Retail, dealer or distributor — pick what fits you.</p>

    <form wire:submit="register" class="mt-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Account type</label>
            <div class="grid grid-cols-3 gap-2">
                @foreach (['customer' => 'Retail', 'dealer' => 'Dealer', 'distributor' => 'Distributor'] as $val => $label)
                    <label class="cursor-pointer rounded-lg border px-3 py-2 text-center text-sm
                        {{ $account_type === $val ? 'border-brand-500 bg-brand-50 text-brand-700 font-medium' : 'border-slate-300 text-slate-600' }}">
                        <input type="radio" wire:model.live="account_type" value="{{ $val }}" class="sr-only"> {{ $label }}
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full name</label>
            <input id="name" type="text" wire:model="name" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
            @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input id="email" type="email" wire:model="email" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                <input id="phone" type="text" wire:model="phone"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
            </div>
        </div>

        @if ($account_type !== 'customer')
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="company_name" class="block text-sm font-medium text-slate-700 mb-1">Company name</label>
                    <input id="company_name" type="text" wire:model="company_name"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
                    @error('company_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="gstin" class="block text-sm font-medium text-slate-700 mb-1">GSTIN</label>
                    <input id="gstin" type="text" wire:model="gstin"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
                </div>
            </div>
        @endif

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input id="password" type="password" wire:model="password" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
                @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm</label>
                <input id="password_confirmation" type="password" wire:model="password_confirmation" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500">
            </div>
        </div>

        <button type="submit" class="w-full rounded-lg bg-brand-600 py-2.5 text-white font-medium hover:bg-brand-700">
            Create account
        </button>
    </form>

    <p class="text-sm text-slate-500 mt-6 text-center">
        Already registered? <a href="{{ route('login') }}" class="text-brand-700 font-medium hover:underline">Sign in</a>
    </p>
</div>
