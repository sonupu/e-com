<?php

namespace App\Livewire\Distributor;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Onboarding extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $company_name = '';
    public string $gstin = '';
    public string $price_tier = 'silver';
    public ?string $tempPassword = null;

    public function onboard(): void
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users', 'email')],
            'phone' => 'nullable|string|max:20',
            'company_name' => 'required|string|max:255',
            'gstin' => 'nullable|string|max:20',
            'price_tier' => 'required|in:silver,gold,platinum',
        ]);

        $password = Str::password(10);

        $dealer = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'company_name' => $this->company_name,
            'gstin' => $this->gstin ?: null,
            'price_tier' => $this->price_tier,
            'distributor_id' => auth()->id(),
            'password' => Hash::make($password),
            'is_active' => true,
        ]);
        $dealer->assignRole('dealer');

        AuditLog::record('dealer.onboarded', $dealer);

        $this->tempPassword = $password;
        $this->reset('name', 'email', 'phone', 'company_name', 'gstin');
        $this->price_tier = 'silver';
        session()->flash('status', 'Dealer onboarded successfully.');
    }

    public function render()
    {
        return view('livewire.distributor.onboarding');
    }
}
