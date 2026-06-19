<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\Cart;
use Livewire\Component;

class Compare extends Component
{
    public array $ids = [];

    public function mount(): void
    {
        $this->ids = session()->get('compare', []);
    }

    public function remove(int $id): void
    {
        $this->ids = collect($this->ids)->reject(fn ($i) => $i === $id)->values()->all();
        session()->put('compare', $this->ids);
    }

    public function clear(): void
    {
        $this->ids = [];
        session()->forget('compare');
    }

    public function render(Cart $cart)
    {
        $products = Product::with('attributes', 'priceTiers')->whereIn('id', $this->ids)->get();

        // Union of all spec attribute names across compared products.
        $specNames = $products->flatMap->attributes->pluck('name')->unique()->values();

        return view('livewire.storefront.compare', [
            'products' => $products,
            'specNames' => $specNames,
            'tier' => $cart->tier(),
        ]);
    }
}
