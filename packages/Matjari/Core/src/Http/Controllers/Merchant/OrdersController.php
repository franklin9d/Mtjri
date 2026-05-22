<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Services\WhatsAppService;

class OrdersController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $query = DB::table('orders')->where('matjari_store_id', $store->id);
        if ($request->filled('status')) $query->where('matjari_payment_status', $request->status);
        $orders = $query->latest()->paginate(20);
        return view('matjari::merchant.orders.index', compact('orders', 'store'));
    }

    public function show(Request $request, $id)
    {
        $order = DB::table('orders')->where('id', $id)
            ->where('matjari_store_id', $request->_matjari_store->id)->first();
        if (!$order) abort(404);
        $items = DB::table('order_items')->where('order_id', $id)->get();
        return view('matjari::merchant.orders.show', compact('order', 'items'));
    }

    public function confirm($id) { DB::table('orders')->where('id', $id)->update(['status' => 'confirmed']); return back()->with('success', 'تم تأكيد الطلب'); }
    public function ship($id) { DB::table('orders')->where('id', $id)->update(['matjari_shipping_status' => 'shipped']); return back()->with('success', 'تم شحن الطلب'); }
    public function deliver($id) { DB::table('orders')->where('id', $id)->update(['matjari_shipping_status' => 'delivered', 'status' => 'completed']); return back()->with('success', 'تم تسليم الطلب'); }
    public function cancel($id) { DB::table('orders')->where('id', $id)->update(['status' => 'canceled']); return back()->with('success', 'تم إلغاء الطلب'); }
    public function updateStatus(Request $request, $id) { DB::table('orders')->where('id', $id)->update(['status' => $request->status]); return back()->with('success', 'تم تحديث الحالة'); }

    public function notifyWhatsapp(Request $request, $id, WhatsAppService $wa)
    {
        $order = DB::table('orders')->find($id);
        $link = $wa->generateLink($order->matjari_whatsapp ?? $order->customer_phone, 'تم تحديث حالة طلبك');
        return redirect($link);
    }
}
