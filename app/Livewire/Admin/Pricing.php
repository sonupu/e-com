<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.panel')]
class Pricing extends Component
{
    public ?int $productId = null;
    public string $search = '';

    /** @var array<int,array{id:?int,tier:string,min_qty:int,price:float}> */
    public array $rows = [];

    public function selectProduct(int $id): void
    {
        $this->productId = $id;
        $this->loadRows();
    }

    private function loadRows(): void
    {
        $product = Product::with('priceTiers')->find($this->productId);
        $this->rows = $product->priceTiers
            ->sortBy([['tier', 'asc'], ['min_qty', 'asc']])
            ->map(fn ($t) => ['id' => $t->id, 'tier' => $t->tier, 'min_qty' => $t->min_qty, 'price' => (float) $t->price])
            ->values()->all();
    }

    public function addRow(): void
    {
        $this->rows[] = ['id' => null, 'tier' => 'retail', 'min_qty' => 1, 'price' => 0];
    }

    public function removeRow(int $i): void
    {
        unset($this->rows[$i]);
        $this->rows = array_values($this->rows);
    }

    public function save(): void
    {
        $this->validate([
            'rows.*.tier' => 'required|in:retail,silver,gold,platinum',
            'rows.*.min_qty' => 'required|integer|min:1',
            'rows.*.price' => 'required|numeric|min:0',
        ]);

        $product = Product::findOrFail($this->productId);
        $product->priceTiers()->delete();
        foreach ($this->rows as $row) {
            $product->priceTiers()->create([
                'tier' => $row['tier'], 'min_qty' => $row['min_qty'], 'price' => $row['price'],
            ]);
        }

        AuditLog::record('pricing.updated', $product, ['tiers' => count($this->rows)]);
        $this->loadRows();
        session()->flash('status', 'Pricing updated.');
    }

    public function render()
    {
        $products = Product::when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('sku', 'like', "%{$this->search}%"))
            ->orderBy('name')->limit(30)->get(['id', 'name', 'sku']);

        return view('livewire.admin.pricing', [
            'products' => $products,
            'selected' => $this->productId ? Product::find($this->productId) : null,
        ]);
    }
}
