<?php

namespace App\Livewire\Storefront;

use App\Services\Cart;
use Livewire\Component;

class CartPage extends Component
{
    public array $qty = [];

    public function mount(Cart $cart): void
    {
        foreach ($cart->lines() as $line) {
            $this->qty[$line['product']->id] = $line['quantity'];
        }
    }

    public function updateQty(int $productId, Cart $cart): void
    {
        $cart->update($productId, max(0, (int) ($this->qty[$productId] ?? 1)));
        $this->dispatch('cart-updated');
    }

    public function remove(int $productId, Cart $cart): void
    {
        $cart->remove($productId);
        unset($this->qty[$productId]);
        $this->dispatch('cart-updated');
    }

    public function render(Cart $cart)
    {
        return view('livewire.storefront.cart-page', [
            'lines' => $cart->lines(),
            'totals' => $cart->totals(),
            'tier' => $cart->tier(),
        ]);
    }
}
