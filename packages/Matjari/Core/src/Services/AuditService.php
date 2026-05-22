<?php

namespace Matjari\Core\Services;

use Matjari\Core\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

/**
 * خدمة سجلات التدقيق - Audit Service
 * تسجل كل العمليات الحساسة في النظام
 */
class AuditService
{
    /**
     * تسجيل عملية في سجل التدقيق
     *
     * @param string      $action     مثل: store.created, product.deleted
     * @param mixed       $entity     النموذج المتأثر
     * @param array       $oldValues  القيم القديمة
     * @param array       $newValues  القيم الجديدة
     * @param string|null $note       ملاحظة إضافية
     */
    public function log(string $action, $entity = null, array $oldValues = [], array $newValues = [], ?string $note = null)
    {
        return AuditLog::create([
            'actor_type'  => Auth::user() ? get_class(Auth::user()) : null,
            'actor_id'    => Auth::id(),
            'actor_name'  => Auth::user()->name ?? 'System',
            'action'      => $action,
            'entity_type' => $entity ? get_class($entity) : null,
            'entity_id'   => $entity->id ?? null,
            'old_values'  => $oldValues ?: null,
            'new_values'  => $newValues ?: null,
            'note'        => $note,
            'ip_address'  => request()->ip(),
            'user_agent'  => request()->userAgent(),
            'store_id'    => $entity->matjari_store_id ?? null,
        ]);
    }

    /**
     * تسجيل إنشاء
     */
    public function logCreated($entity, ?string $note = null)
    {
        return $this->log(
            class_basename($entity) . '.created',
            $entity,
            [],
            $entity->toArray(),
            $note
        );
    }

    /**
     * تسجيل تحديث
     */
    public function logUpdated($entity, array $oldValues, ?string $note = null)
    {
        return $this->log(
            class_basename($entity) . '.updated',
            $entity,
            $oldValues,
            $entity->toArray(),
            $note
        );
    }

    /**
     * تسجيل حذف
     */
    public function logDeleted($entity, ?string $note = null)
    {
        return $this->log(
            class_basename($entity) . '.deleted',
            $entity,
            $entity->toArray(),
            [],
            $note
        );
    }

    /**
     * تسجيل تغيير حالة
     */
    public function logStatusChange($entity, string $oldStatus, string $newStatus, ?string $note = null)
    {
        return $this->log(
            class_basename($entity) . '.status_changed',
            $entity,
            ['status' => $oldStatus],
            ['status' => $newStatus],
            $note
        );
    }
}
