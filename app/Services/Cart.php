<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping cart. Prices are resolved against the current
 * user's price tier so dealers/distributors see their negotiated rates.
 */
class Cart
{
    private const KEY = 'cart';

    public function tier(): string
    {
        $user = auth()->user();

        return $user?->price_tier ?? 'retail';
    }

    /** @return array<int,int> productId => qty */
    private function raw(): array
    {
        return session()->get(self::KEY, []);
    }

    public function add(int $productId, int $qty = 1): void
    {
        $items = $this->raw();
        $items[$productId] = ($items[$productId] ?? 0) + $qty;
        session()->put(self::KEY, $items);
    }

    public function update(int $productId, int $qty): void
    {
        $items = $this->raw();
        if ($qty <= 0) {
            unset($items[$productId]);
        } else {
            $items[$productId] = $qty;
        }
        session()->put(self::KEY, $items);
    }

    public function remove(int $productId): void
    {
        $items = $this->raw();
        unset($items[$productId]);
        session()->put(self::KEY, $items);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return empty($this->raw());
    }

    /**
     * Hydrated line items with tier-aware unit pricing.
     *
     * @return Collection<int,array>
     */
    public function lines(): Collection
    {
        $items = $this->raw();
        if (empty($items)) {
            return collect();
        }

        $products = Product::with('priceTiers')->whereIn('id', array_keys($items))->get()->keyBy('id');
        $tier = $this->tier();

        return collect($items)->map(function (int $qty, int $id) use ($products, $tier) {
            $product = $products->get($id);
            if (! $product) {
                return null;
            }
            $unit = $product->priceFor($tier, $qty);

            return [
                'product' => $product,
                'quantity' => $qty,
                'unit_price' => $unit,
                'tax_rate' => (float) $product->tax_rate,
                'line_total' => round($unit * $qty, 2),
            ];
        })->filter()->values();
    }

    /** @return array{subtotal:float,tax_total:float,grand_total:float} */
    public function totals(): array
    {
        $subtotal = 0.0;
        $tax = 0.0;
        foreach ($this->lines() as $line) {
            $subtotal += $line['line_total'];
            $tax += round($line['line_total'] * $line['tax_rate'] / 100, 2);
        }

        return [
            'subtotal' => round($subtotal, 2),
            'tax_total' => round($tax, 2),
            'grand_total' => round($subtotal + $tax, 2),
        ];
    }
}
