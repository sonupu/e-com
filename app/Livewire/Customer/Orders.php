<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Orders extends Component
{
    use WithPagination;

    public string $status = '';

    public function render()
    {
        $orders = Order::where('user_id', auth()->id())
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->latest()->paginate(12);

        return view('livewire.customer.orders', ['orders' => $orders]);
    }
}
