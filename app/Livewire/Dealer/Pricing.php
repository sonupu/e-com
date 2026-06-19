<?php

namespace App\Livewire\Dealer;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('components.layouts.panel')]
class Pricing extends Component
{
    use WithPagination;

    public string $search = '';

    public function render()
    {
        $tier = auth()->user()->price_tier;

        $products = Product::with('priceTiers')->where('is_active', true)
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('sku', 'like', "%{$this->search}%"))
            ->orderBy('name')->paginate(15);

        return view('livewire.dealer.pricing', ['products' => $products, 'tier' => $tier]);
    }
}
