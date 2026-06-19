<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'name', 'code', 'type', 'value', 'min_order', 'starts_at', 'ends_at', 'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_order' => 'decimal:2',
        'starts_at' => 'date',
        'ends_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function isValid(float $orderTotal): bool
    {
        if (! $this->is_active || $orderTotal < (float) $this->min_order) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }
        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public function discountFor(float $orderTotal): float
    {
        if (! $this->isValid($orderTotal)) {
            return 0;
        }

        return $this->type === 'percent'
            ? round($orderTotal * (float) $this->value / 100, 2)
            : min((float) $this->value, $orderTotal);
    }
}
