<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Services\Cart;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class Search extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $q = '';

    public function render(Cart $cart)
    {
        $products = Product::with('priceTiers', 'media')->where('is_active', true)
            ->when($this->q, fn ($query) => $query->where(fn ($w) => $w
                ->where('name', 'like', "%{$this->q}%")
                ->orWhere('sku', 'like', "%{$this->q}%")
                ->orWhere('brand', 'like', "%{$this->q}%")))
            ->paginate(12);

        return view('livewire.storefront.search', [
            'products' => $products,
            'tier' => $cart->tier(),
        ]);
    }
}
