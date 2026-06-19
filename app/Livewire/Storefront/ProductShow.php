<?php

namespace App\Livewire\Storefront;

use App\Models\Product;
use App\Models\WishlistItem;
use App\Services\Cart;
use Livewire\Component;

class ProductShow extends Component
{
    public Product $product;
    public int $quantity = 1;

    public function mount(Product $product): void
    {
        $this->product = $product->load('attributes', 'media', 'priceTiers', 'category');
    }

    public function addToCart(Cart $cart): void
    {
        $cart->add($this->product->id, max(1, $this->quantity));
        $this->dispatch('cart-updated');
        session()->flash('status', "Added {$this->quantity} × {$this->product->name} to cart.");
    }

    public function addToWishlist(): void
    {
        if (! auth()->check()) {
            $this->redirect(route('login'), navigate: true);

            return;
        }
        WishlistItem::firstOrCreate(['user_id' => auth()->id(), 'product_id' => $this->product->id]);
        session()->flash('status', 'Saved to wishlist.');
    }

    public function addToCompare(): void
    {
        $ids = collect(session()->get('compare', []))->push($this->product->id)->unique()->take(4)->values()->all();
        session()->put('compare', $ids);
        $this->dispatch('notify', message: 'Added to comparison');
    }

    public function render(Cart $cart)
    {
        $tier = $cart->tier();

        return view('livewire.storefront.product-show', [
            'tier' => $tier,
            'unitPrice' => $this->product->priceFor($tier, max(1, $this->quantity)),
            'related' => Product::where('category_id', $this->product->category_id)
                ->where('id', '!=', $this->product->id)->where('is_active', true)
                ->with('priceTiers', 'media')->take(4)->get(),
        ]);
    }
}
