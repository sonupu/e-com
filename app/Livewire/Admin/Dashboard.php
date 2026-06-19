<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use App\Models\Product;
use App\Models\Rfq;
use App\Models\SupportTicket;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard', [
            'revenue' => Order::where('payment_status', 'paid')->sum('grand_total'),
            'orderCount' => Order::count(),
            'pendingRfqs' => Rfq::whereIn('status', ['submitted', 'under_review'])->count(),
            'openTickets' => SupportTicket::whereNotIn('status', ['resolved', 'closed'])->count(),
            'productCount' => Product::count(),
            'userCount' => User::count(),
            'lowStock' => Product::where('stock', '<', 20)->orderBy('stock')->take(5)->get(),
            'recentOrders' => Order::with('user')->latest()->take(6)->get(),
        ]);
    }
}
