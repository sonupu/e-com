<?php

namespace App\Livewire\Customer;

use App\Models\Rfq;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Rfqs extends Component
{
    use WithPagination;

    public function render()
    {
        $rfqs = Rfq::where('user_id', auth()->id())->withCount('items')->latest()->paginate(12);

        return view('livewire.customer.rfqs', ['rfqs' => $rfqs]);
    }
}
