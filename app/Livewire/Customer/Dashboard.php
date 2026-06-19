<?php

namespace App\Livewire\Customer;

use App\Models\Order;
use App\Models\Rfq;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Dashboard extends Component
{
    public function render()
    {
        $userId = auth()->id();

        return view('livewire.customer.dashboard', [
            'orderCount' => Order::where('user_id', $userId)->count(),
            'openRfqs' => Rfq::where('user_id', $userId)->whereNotIn('status', ['converted', 'rejected', 'expired'])->count(),
            'spend' => Order::where('user_id', $userId)->where('payment_status', 'paid')->sum('grand_total'),
            'recentOrders' => Order::where('user_id', $userId)->latest()->take(5)->get(),
        ]);
    }
}
