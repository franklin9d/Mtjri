<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantStaff extends Model
{
    protected $table = 'matjari_merchant_staff';

    protected $fillable = [
        'store_id', 'user_id', 'role',
        'permissions', 'display_name', 'phone',
        'notes', 'is_active', 'invited_at', 'joined_at',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_active' => 'boolean',
        'invited_at' => 'datetime',
        'joined_at' => 'datetime',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(\Webkul\User\Models\Admin::class, 'user_id');
    }

    public function hasPermission(string $permission): bool
    {
        $permissions = $this->permissions ?? [];
        return in_array($permission, $permissions) || in_array('*', $permissions);
    }
}
