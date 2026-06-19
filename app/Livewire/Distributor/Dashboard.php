<?php

namespace App\Livewire\Distributor;

use App\Models\Order;
use App\Models\StockRequest;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        $dealerIds = User::where('distributor_id', $user->id)->pluck('id');

        return view('livewire.distributor.dashboard', [
            'user' => $user,
            'dealerCount' => $dealerIds->count(),
            'pendingStock' => StockRequest::where('distributor_id', $user->id)->where('status', 'requested')->count(),
            'territoryRevenue' => Order::whereIn('user_id', $dealerIds)->sum('grand_total'),
            'topDealers' => User::where('distributor_id', $user->id)
                ->withSum('orders', 'grand_total')->orderByDesc('orders_sum_grand_total')->take(5)->get(),
        ]);
    }
}
