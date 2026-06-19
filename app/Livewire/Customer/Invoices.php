<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Invoices extends Component
{
    use WithPagination;

    public function render()
    {
        $orders = Order::where('user_id', auth()->id())
            ->whereNotNull('placed_at')->latest()->paginate(15);

        return view('livewire.customer.invoices', ['orders' => $orders]);
    }
}
