<?php

namespace Matjari\Core\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Matjari\Core\Models\Store;
use Matjari\Core\Models\MerchantStaff;

/**
 * Middleware للتحقق من أن التاجر المسجل دخوله هو مالك المتجر
 * أو موظف لديه صلاحيات.
 */
class EnsureMerchantOwnsStore
{
    public function handle(Request $request, Closure $next, ?string $permission = null)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('matjari.merchant.login');
        }

        // الحصول على معرّف المتجر من المسار
        $storeId = $request->route('store_id') ?? $request->route('store');

        if (!$storeId) {
            // محاولة الحصول على متجر مالكه المستخدم الحالي
            $store = Store::where('owner_id', $user->id)->first();
            if ($store) {
                $storeId = $store->id;
                $request->route()->setParameter('store_id', $storeId);
            } else {
                abort(403, 'لا يوجد متجر مرتبط بحسابك');
            }
        }

        $store = Store::find($storeId);

        if (!$store) {
            abort(404, 'المتجر غير موجود');
        }

        // التحقق من أن المستخدم هو المالك
        $isOwner = $store->owner_id === $user->id;
        $isStaff = false;

        if (!$isOwner) {
            // التحقق من كونه موظف
            $staff = MerchantStaff::where('store_id', $store->id)
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->first();

            if ($staff) {
                $isStaff = true;
                // التحقق من الصلاحية المطلوبة
                if ($permission && !$staff->hasPermission($permission)) {
                    abort(403, 'ليس لديك صلاحية للقيام بهذا الإجراء');
                }
            }
        }

        if (!$isOwner && !$isStaff) {
            abort(403, 'غير مصرّح لك بالوصول لهذا المتجر');
        }

        // مشاركة المتجر مع views والـ app
        app()->instance('matjari.current_store', $store);
        view()->share('currentStore', $store);
        $request->merge(['_matjari_store' => $store, '_matjari_is_owner' => $isOwner]);

        return $next($request);
    }
}
