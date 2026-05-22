<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StorePaymentMethod extends Model
{
    protected $table = 'matjari_store_payment_methods';

    protected $fillable = [
        'store_id', 'method', 'label', 'details',
        'instructions', 'min_amount', 'max_amount',
        'extra_fee', 'extra_fee_type',
        'is_active', 'requires_proof', 'sort_order',
    ];

    protected $casts = [
        'details' => 'array',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'extra_fee' => 'decimal:2',
        'is_active' => 'boolean',
        'requires_proof' => 'boolean',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getDisplayNameAttribute(): string
    {
        if ($this->label) return $this->label;

        return trans('matjari::payment.methods.' . $this->method);
    }

    public function getDefaultInstructionsAttribute(): string
    {
        return trans('matjari::payment.descriptions.' . $this->method);
    }
}
