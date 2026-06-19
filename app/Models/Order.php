<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'rfq_id', 'status', 'payment_status',
        'payment_method', 'payment_reference', 'subtotal', 'tax_total',
        'shipping_total', 'discount_total', 'grand_total', 'shipping_address',
        'billing_address', 'shipment_tracking', 'shipment_carrier', 'notes', 'placed_at',
    ];

    protected $casts = [
        'shipping_address' => 'array',
        'billing_address' => 'array',
        'subtotal' => 'decimal:2',
        'tax_total' => 'decimal:2',
        'shipping_total' => 'decimal:2',
        'discount_total' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'placed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(OrderReturn::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'delivered' => 'green',
            'shipped', 'processing', 'confirmed' => 'blue',
            'cancelled' => 'red',
            default => 'amber',
        };
    }
}
