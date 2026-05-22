<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * متجري | Matjari - موديل خطة الاشتراك
 */
class SubscriptionPlan extends Model
{
    protected $table = 'matjari_subscription_plans';

    protected $fillable = [
        'key', 'name', 'name_en', 'description',
        'price_monthly', 'price_yearly', 'currency',
        'product_limit', 'staff_limit', 'store_limit',
        'order_limit_monthly', 'storage_limit_mb',
        'custom_domain_enabled', 'analytics_enabled',
        'advanced_analytics_enabled', 'coupons_enabled',
        'whatsapp_checkout_enabled', 'multi_currency_enabled',
        'priority_support', 'api_access', 'remove_branding',
        'features', 'sort_order', 'color', 'icon',
        'is_featured', 'is_active',
    ];

    protected $casts = [
        'price_monthly' => 'decimal:2',
        'price_yearly' => 'decimal:2',
        'features' => 'array',
        'custom_domain_enabled' => 'boolean',
        'analytics_enabled' => 'boolean',
        'advanced_analytics_enabled' => 'boolean',
        'coupons_enabled' => 'boolean',
        'whatsapp_checkout_enabled' => 'boolean',
        'multi_currency_enabled' => 'boolean',
        'priority_support' => 'boolean',
        'api_access' => 'boolean',
        'remove_branding' => 'boolean',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class, 'plan_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getIsFreeAttribute(): bool
    {
        return $this->price_monthly == 0 && $this->price_yearly == 0;
    }

    public function getIsUnlimitedProductsAttribute(): bool
    {
        return $this->product_limit === -1;
    }
}
