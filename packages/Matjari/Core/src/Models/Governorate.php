<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * متجري | Matjari - موديل المحافظة
 */
class Governorate extends Model
{
    protected $table = 'matjari_governorates';

    protected $fillable = [
        'code', 'name_ar', 'name_en', 'name_ku',
        'country_code', 'latitude', 'longitude',
        'region', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'is_active' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeIraqi($query)
    {
        return $query->where('country_code', 'IQ');
    }

    public function getDisplayNameAttribute(): string
    {
        return app()->getLocale() === 'en'
            ? $this->name_en
            : $this->name_ar;
    }
}
