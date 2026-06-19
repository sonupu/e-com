<?php

namespace App\Livewire\Customer;

use App\Models\WishlistItem;
use App\Services\Cart;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Wishlist extends Component
{
    public function remove(int $id): void
    {
        WishlistItem::where('user_id', auth()->id())->where('id', $id)->delete();
    }

    public function moveToCart(int $productId, int $itemId, Cart $cart): void
    {
        $cart->add($productId, 1);
        WishlistItem::where('user_id', auth()->id())->where('id', $itemId)->delete();
        $this->dispatch('cart-updated');
        session()->flash('status', 'Moved to cart.');
    }

    public function render()
    {
        return view('livewire.customer.wishlist', [
            'items' => WishlistItem::with('product.priceTiers')->where('user_id', auth()->id())->latest()->get(),
            'tier' => app(Cart::class)->tier(),
        ]);
    }
}
