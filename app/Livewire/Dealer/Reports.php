<?php

namespace App\Livewire\Dealer;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Reports extends Component
{
    public function render()
    {
        $userId = auth()->id();

        $monthly = Order::where('user_id', $userId)
            ->whereNotNull('placed_at')
            ->selectRaw("strftime('%Y-%m', placed_at) as month, COUNT(*) as orders, SUM(grand_total) as total")
            ->groupBy('month')->orderBy('month', 'desc')->limit(6)->get();

        $topProducts = OrderItem::whereHas('order', fn ($q) => $q->where('user_id', $userId))
            ->select('name', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(line_total) as total'))
            ->groupBy('name')->orderByDesc('qty')->limit(5)->get();

        return view('livewire.dealer.reports', compact('monthly', 'topProducts'));
    }
}
