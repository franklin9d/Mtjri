<?php

namespace Matjari\Core\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'matjari_audit_logs';

    protected $fillable = [
        'actor_id', 'actor_type', 'actor_name', 'actor_email',
        'store_id', 'action', 'entity_type', 'entity_id', 'entity_name',
        'description', 'old_values', 'new_values', 'metadata',
        'ip_address', 'user_agent', 'request_method', 'request_url',
        'severity', 'category',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
        'metadata' => 'array',
    ];

    /**
     * تسجيل حدث في الـ Audit Log
     */
    public static function log(array $data): self
    {
        $request = request();

        return self::create(array_merge([
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request_method' => $request->method(),
            'request_url' => $request->fullUrl(),
        ], $data));
    }
}
