<?php

namespace App\Livewire\Customer;

use App\Models\OrderReturn;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Returns extends Component
{
    public function render()
    {
        return view('livewire.customer.returns', [
            'returns' => OrderReturn::with('order')->where('user_id', auth()->id())->latest()->get(),
        ]);
    }
}
