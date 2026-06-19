<?php

namespace App\Livewire\Storefront;

use App\Services\Cart;
use Livewire\Component;

class AddToCart extends Component
{
    public int $productId;
    public int $quantity = 1;
    public bool $showQty = false;

    public function add(Cart $cart): void
    {
        $cart->add($this->productId, max(1, $this->quantity));
        $this->dispatch('cart-updated');
        $this->dispatch('notify', message: 'Added to cart');
    }

    public function render()
    {
        return view('livewire.storefront.add-to-cart');
    }
}
