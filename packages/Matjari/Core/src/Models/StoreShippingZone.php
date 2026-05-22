<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreShippingZone extends Model
{
    protected $table = 'matjari_store_shipping_zones';

    protected $fillable = [
        'store_id', 'governorate_id', 'price',
        'estimated_days_min', 'estimated_days_max',
        'free_shipping_threshold', 'cod_enabled',
        'cod_extra_fee', 'notes', 'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'free_shipping_threshold' => 'decimal:2',
        'cod_extra_fee' => 'decimal:2',
        'cod_enabled' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function getEstimatedDaysAttribute(): string
    {
        if ($this->estimated_days_min === $this->estimated_days_max) {
            return $this->estimated_days_min;
        }
        return "{$this->estimated_days_min}-{$this->estimated_days_max}";
    }
}
