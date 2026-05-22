<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StoreSetting extends Model
{
    protected $table = 'matjari_store_settings';

    protected $fillable = ['store_id', 'key', 'value', 'type'];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    /**
     * Cast حسب النوع
     */
    public function getCastedValueAttribute()
    {
        return match($this->type) {
            'integer' => (int) $this->value,
            'float'   => (float) $this->value,
            'boolean' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'json', 'array' => json_decode($this->value, true),
            default   => $this->value,
        };
    }

    /**
     * Helper: قراءة إعداد لمتجر
     */
    public static function get(int $storeId, string $key, $default = null)
    {
        $setting = self::where('store_id', $storeId)->where('key', $key)->first();
        return $setting ? $setting->casted_value : $default;
    }

    /**
     * Helper: حفظ إعداد لمتجر
     */
    public static function set(int $storeId, string $key, $value, string $type = 'string'): self
    {
        if (in_array($type, ['json', 'array'])) {
            $value = is_string($value) ? $value : json_encode($value);
        } elseif ($type === 'boolean') {
            $value = $value ? '1' : '0';
        }

        return self::updateOrCreate(
            ['store_id' => $storeId, 'key' => $key],
            ['value' => $value, 'type' => $type]
        );
    }
}
