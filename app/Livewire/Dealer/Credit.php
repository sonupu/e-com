<?php

namespace App\Livewire\Dealer;

use App\Models\CreditTransaction;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Credit extends Component
{
    public function render()
    {
        $user = auth()->user();

        return view('livewire.dealer.credit', [
            'user' => $user,
            'transactions' => CreditTransaction::where('user_id', $user->id)->latest()->get(),
        ]);
    }
}
