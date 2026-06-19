<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'brand', 'unit',
        'short_description', 'description', 'mrp', 'base_price', 'tax_rate',
        'stock', 'is_active', 'is_featured',
    ];

    protected $casts = [
        'mrp' => 'decimal:2',
        'base_price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attributes(): HasMany
    {
        return $this->hasMany(ProductAttribute::class)->orderBy('sort_order');
    }

    public function media(): HasMany
    {
        return $this->hasMany(ProductMedia::class)->orderBy('sort_order');
    }

    public function priceTiers(): HasMany
    {
        return $this->hasMany(PriceTier::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function primaryImage(): ?string
    {
        $primary = $this->media->firstWhere('is_primary', true) ?? $this->media->first();

        return $primary?->path;
    }

    /**
     * Resolve the unit price for a given price tier and quantity.
     * Honours tier-based, dealer-specific and bulk (qty-break) pricing.
     */
    public function priceFor(string $tier = 'retail', int $qty = 1): float
    {
        $match = $this->priceTiers
            ->where('tier', $tier)
            ->where('min_qty', '<=', $qty)
            ->sortByDesc('min_qty')
            ->first();

        if ($match) {
            return (float) $match->price;
        }

        // Fall back to retail tier breaks, then base price.
        $retail = $this->priceTiers
            ->where('tier', 'retail')
            ->where('min_qty', '<=', $qty)
            ->sortByDesc('min_qty')
            ->first();

        return (float) ($retail->price ?? $this->base_price);
    }
}
