<?php

namespace App\Livewire\Distributor;

use App\Models\Order;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Analytics extends Component
{
    public function render()
    {
        $dealerIds = User::where('distributor_id', auth()->id())->pluck('id');

        $monthly = Order::whereIn('user_id', $dealerIds)
            ->whereNotNull('placed_at')
            ->selectRaw("strftime('%Y-%m', placed_at) as month, COUNT(*) as orders, SUM(grand_total) as total")
            ->groupBy('month')->orderBy('month', 'desc')->limit(6)->get();

        return view('livewire.distributor.analytics', [
            'monthly' => $monthly,
            'dealerCount' => $dealerIds->count(),
            'activeDealers' => User::where('distributor_id', auth()->id())->where('is_active', true)->count(),
            'avgOrder' => Order::whereIn('user_id', $dealerIds)->avg('grand_total') ?? 0,
        ]);
    }
}
