<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * متجري | Matjari - موديل المتجر
 */
class Store extends Model
{
    use SoftDeletes;

    protected $table = 'matjari_stores';

    protected $fillable = [
        'owner_id',
        'name',
        'slug',
        'domain',
        'description',
        'about',
        'logo',
        'cover',
        'favicon',
        'email',
        'phone',
        'whatsapp_number',
        'whatsapp_enabled',
        'governorate',
        'city',
        'address',
        'instagram_url',
        'facebook_url',
        'tiktok_url',
        'snapchat_url',
        'twitter_url',
        'youtube_url',
        'template_key',
        'primary_color',
        'secondary_color',
        'delivery_policy',
        'return_policy',
        'privacy_policy',
        'terms',
        'working_hours',
        'plan_id',
        'plan_expires_at',
        'status',
        'is_verified',
        'verified_at',
        'verification_documents',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'whatsapp_enabled' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'plan_expires_at' => 'datetime',
        'working_hours' => 'array',
        'verification_documents' => 'array',
    ];

    // ============================================
    // العلاقات (Relations)
    // ============================================

    /**
     * صاحب المتجر
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'owner_id');
    }

    /**
     * الخطة الحالية
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan_id');
    }

    /**
     * إعدادات المتجر
     */
    public function settings(): HasMany
    {
        return $this->hasMany(StoreSetting::class);
    }

    /**
     * مناطق الشحن
     */
    public function shippingZones(): HasMany
    {
        return $this->hasMany(StoreShippingZone::class);
    }

    /**
     * طرق الدفع
     */
    public function paymentMethods(): HasMany
    {
        return $this->hasMany(StorePaymentMethod::class);
    }

    /**
     * الموظفين
     */
    public function staff(): HasMany
    {
        return $this->hasMany(MerchantStaff::class);
    }

    /**
     * إيصالات الدفع
     */
    public function paymentProofs(): HasMany
    {
        return $this->hasMany(PaymentProof::class);
    }

    // ============================================
    // Accessors
    // ============================================

    /**
     * رابط الشعار الكامل
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (!$this->logo) return null;
        return Storage::url($this->logo);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (!$this->cover) return null;
        return Storage::url($this->cover);
    }

    public function getFaviconUrlAttribute(): ?string
    {
        if (!$this->favicon) return asset('themes/matjari/images/favicon.png');
        return Storage::url($this->favicon);
    }

    /**
     * رابط المتجر
     */
    public function getUrlAttribute(): string
    {
        if ($this->domain) {
            return 'https://' . $this->domain;
        }
        return url('/' . $this->slug);
    }

    /**
     * رقم الواتساب بصيغة دولية كاملة
     */
    public function getWhatsappFullNumberAttribute(): ?string
    {
        if (!$this->whatsapp_number) return null;

        $number = preg_replace('/[^0-9]/', '', $this->whatsapp_number);

        // إذا كان رقم عراقي يبدأ بـ 07
        if (strlen($number) === 11 && substr($number, 0, 2) === '07') {
            $number = '964' . substr($number, 1);
        }
        // إذا كان بدون رمز الدولة وطوله 10 أرقام
        elseif (strlen($number) === 10 && substr($number, 0, 1) === '7') {
            $number = '964' . $number;
        }

        return $number;
    }

    /**
     * رابط واتساب جاهز
     */
    public function getWhatsappLinkAttribute(): ?string
    {
        $number = $this->whatsapp_full_number;
        return $number ? "https://wa.me/{$number}" : null;
    }

    // ============================================
    // Scopes
    // ============================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeForOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }

    // ============================================
    // Helpers
    // ============================================

    /**
     * هل يستطيع إضافة منتج جديد؟
     */
    public function canAddProduct(): bool
    {
        if (!$this->plan) return $this->products_count < 20;

        $limit = $this->plan->product_limit;
        if ($limit === -1) return true; // غير محدود

        return $this->products_count < $limit;
    }

    /**
     * توليد slug فريد
     */
    public static function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        if (empty($slug)) {
            $slug = 'store-' . Str::random(6);
        }

        $original = $slug;
        $counter = 1;

        while (self::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * هل المتجر نشط للزوار؟
     */
    public function isPublic(): bool
    {
        return $this->status === 'active';
    }
}
