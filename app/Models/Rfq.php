<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rfq extends Model
{
    protected $fillable = [
        'rfq_number', 'user_id', 'status', 'approval_status',
        'notes', 'quoted_total', 'valid_until', 'quoted_at',
    ];

    protected $casts = [
        'quoted_total' => 'decimal:2',
        'valid_until' => 'date',
        'quoted_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RfqItem::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(RfqApproval::class)->orderBy('level');
    }

    public function getRouteKeyName(): string
    {
        return 'rfq_number';
    }

    public function isExpired(): bool
    {
        return $this->valid_until !== null && $this->valid_until->isPast();
    }
}
