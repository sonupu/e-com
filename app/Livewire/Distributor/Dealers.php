<?php

namespace App\Livewire\Distributor;

use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Dealers extends Component
{
    public function toggleActive(int $id): void
    {
        $dealer = User::where('distributor_id', auth()->id())->findOrFail($id);
        $dealer->update(['is_active' => ! $dealer->is_active]);
    }

    public function render()
    {
        return view('livewire.distributor.dealers', [
            'dealers' => User::where('distributor_id', auth()->id())
                ->withCount('orders')->withSum('orders', 'grand_total')->get(),
        ]);
    }
}
