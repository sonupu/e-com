<?php

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Product;
use App\Services\Cart;
use Livewire\Component;

class Home extends Component
{
    public function render(Cart $cart)
    {
        return view('livewire.storefront.home', [
            'tier' => $cart->tier(),
            'categories' => Category::whereNull('parent_id')->where('is_active', true)
                ->withCount('products')->orderBy('sort_order')->get(),
            'featured' => Product::with('priceTiers', 'media')->where('is_active', true)
                ->where('is_featured', true)->latest()->take(8)->get(),
        ]);
    }
}
