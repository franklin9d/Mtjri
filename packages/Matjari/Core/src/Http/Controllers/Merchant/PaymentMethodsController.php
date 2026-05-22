<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\StorePaymentMethod;

class PaymentMethodsController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $methods = StorePaymentMethod::where('store_id', $store->id)->get();
        $available = config('matjari.payment_methods');
        return view('matjari::merchant.payment-methods.index', compact('store', 'methods', 'available'));
    }

    public function update(Request $request, StorePaymentMethod $method)
    {
        $method->update($request->only(['details', 'instructions', 'is_enabled']));
        return back()->with('success', 'تم تحديث طريقة الدفع');
    }

    public function toggle(StorePaymentMethod $method)
    {
        $method->update(['is_enabled' => !$method->is_enabled]);
        return back()->with('success', 'تم تغيير الحالة');
    }
}
