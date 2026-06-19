<?php

namespace App\Livewire\Dealer;

use App\Models\Order;
use App\Models\Rfq;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        return view('livewire.dealer.dashboard', [
            'user' => $user,
            'orderCount' => Order::where('user_id', $user->id)->count(),
            'monthSpend' => Order::where('user_id', $user->id)
                ->whereMonth('placed_at', now()->month)->sum('grand_total'),
            'openRfqs' => Rfq::where('user_id', $user->id)->whereNotIn('status', ['converted', 'rejected'])->count(),
            'recentOrders' => Order::where('user_id', $user->id)->latest()->take(5)->get(),
        ]);
    }
}
