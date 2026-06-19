<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfqApproval extends Model
{
    protected $fillable = [
        'rfq_id', 'approver_id', 'level', 'status', 'comment', 'acted_at',
    ];

    protected $casts = ['acted_at' => 'datetime'];

    public function rfq(): BelongsTo
    {
        return $this->belongsTo(Rfq::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
