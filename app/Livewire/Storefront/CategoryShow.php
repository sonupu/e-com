<?php

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Product;
use App\Services\Cart;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CategoryShow extends Component
{
    use WithPagination;

    public Category $category;

    #[Url(as: 'sort')]
    public string $sort = 'featured';

    #[Url(as: 'q')]
    public string $search = '';

    #[Url]
    public ?string $brand = null;

    public function mount(Category $category): void
    {
        $this->category = $category;
    }

    public function updating($name): void
    {
        if (in_array($name, ['sort', 'search', 'brand'])) {
            $this->resetPage();
        }
    }

    public function render(Cart $cart)
    {
        $query = Product::with('priceTiers', 'media')
            ->where('category_id', $this->category->id)
            ->where('is_active', true)
            ->when($this->search, fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$this->search}%")
                ->orWhere('sku', 'like', "%{$this->search}%")))
            ->when($this->brand, fn ($q) => $q->where('brand', $this->brand));

        $query = match ($this->sort) {
            'price_asc' => $query->orderBy('base_price'),
            'price_desc' => $query->orderByDesc('base_price'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('is_featured')->orderBy('name'),
        };

        return view('livewire.storefront.category-show', [
            'products' => $query->paginate(9),
            'brands' => Product::where('category_id', $this->category->id)->distinct()->pluck('brand')->filter()->values(),
            'tier' => $cart->tier(),
        ]);
    }
}
