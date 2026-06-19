<?php

namespace App\Livewire\Auth;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.auth')]
class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $account_type = 'customer'; // customer | dealer | distributor
    public string $company_name = '';
    public string $gstin = '';

    public function register()
    {
        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'account_type' => 'required|in:customer,dealer,distributor',
            'company_name' => 'required_if:account_type,dealer,distributor|nullable|string|max:255',
            'gstin' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?: null,
            'company_name' => $validated['company_name'] ?: null,
            'gstin' => $validated['gstin'] ?: null,
            'price_tier' => $validated['account_type'] === 'dealer' ? 'silver' : 'retail',
            'password' => Hash::make($validated['password']),
        ]);

        // Dealers/distributors require admin verification before B2B pricing is active.
        $user->assignRole($validated['account_type']);

        AuditLog::record('auth.register', $user, ['type' => $validated['account_type']]);

        Auth::login($user);
        session()->regenerate();

        return redirect()->route($user->dashboardRoute());
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
