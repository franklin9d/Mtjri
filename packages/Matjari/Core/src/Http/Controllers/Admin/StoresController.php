<?php

namespace Matjari\Core\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Store;
use Matjari\Core\Services\AuditService;
use Illuminate\Support\Facades\Auth;

class StoresController extends Controller
{
    protected AuditService $audit;

    public function __construct(AuditService $audit)
    {
        $this->audit = $audit;
    }

    public function index(Request $request)
    {
        $query = Store::with(['owner', 'plan', 'governorate']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('slug', 'like', '%' . $request->q . '%')
                  ->orWhere('whatsapp_number', 'like', '%' . $request->q . '%');
            });
        }
        if ($request->filled('plan_id')) {
            $query->where('plan_id', $request->plan_id);
        }

        $stores = $query->latest()->paginate(20);
        return view('matjari::admin.stores.index', compact('stores'));
    }

    public function pending()
    {
        $stores = Store::with(['owner', 'plan'])->where('status', 'pending')->latest()->paginate(20);
        return view('matjari::admin.stores.pending', compact('stores'));
    }

    public function show(Store $store)
    {
        $store->load(['owner', 'plan', 'governorate', 'shippingZones', 'paymentMethods', 'staff']);
        return view('matjari::admin.stores.show', compact('store'));
    }

    public function approve(Store $store)
    {
        $old = $store->status;
        $store->update(['status' => 'active']);
        $this->audit->logStatusChange($store, $old, 'active', 'تمت الموافقة على المتجر');
        return redirect()->back()->with('success', 'تمت الموافقة على المتجر بنجاح');
    }

    public function reject(Request $request, Store $store)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $old = $store->status;
        $store->update(['status' => 'rejected']);
        $this->audit->logStatusChange($store, $old, 'rejected', $request->reason);
        return redirect()->back()->with('success', 'تم رفض المتجر');
    }

    public function suspend(Request $request, Store $store)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $old = $store->status;
        $store->update(['status' => 'suspended']);
        $this->audit->logStatusChange($store, $old, 'suspended', $request->reason);
        return redirect()->back()->with('success', 'تم تعليق المتجر');
    }

    public function activate(Store $store)
    {
        $old = $store->status;
        $store->update(['status' => 'active']);
        $this->audit->logStatusChange($store, $old, 'active', 'تم تفعيل المتجر');
        return redirect()->back()->with('success', 'تم تفعيل المتجر');
    }

    public function verify(Store $store)
    {
        $store->update(['is_verified' => true]);
        $this->audit->log('store.verified', $store);
        return redirect()->back()->with('success', 'تم توثيق المتجر');
    }

    public function destroy(Store $store)
    {
        $this->audit->logDeleted($store, 'حذف المتجر');
        $store->delete();
        return redirect()->route('matjari.admin.stores.index')->with('success', 'تم حذف المتجر');
    }

    /**
     * تسجيل الدخول كصاحب متجر (للدعم الفني)
     */
    public function loginAs(Store $store)
    {
        if (!$store->owner) {
            return redirect()->back()->with('error', 'مالك المتجر غير موجود');
        }

        $this->audit->log('admin.login_as_store_owner', $store, [], [], 'تسجيل الدخول كصاحب متجر');

        // حفظ admin ID في session للعودة
        session(['matjari.admin_impersonator_id' => Auth::id()]);
        Auth::loginUsingId($store->owner->id);

        return redirect()->route('matjari.merchant.dashboard');
    }
}
