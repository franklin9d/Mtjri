<?php
namespace Matjari\Core\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Governorate;
use Matjari\Core\Models\StoreShippingZone;
use Matjari\Core\Models\StorePaymentMethod;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $governorates = Governorate::active()->orderBy('sort_order')->get();
        $shippingZones = StoreShippingZone::where('store_id', $store->id)
            ->where('is_enabled', true)->get()->keyBy('governorate_id');
        $paymentMethods = StorePaymentMethod::where('store_id', $store->id)
            ->where('is_enabled', true)->get();
        return view('matjari::shop.checkout.index', compact('store', 'governorates', 'shippingZones', 'paymentMethods'));
    }

    public function placeOrder(Request $request)
    {
        $store = $request->_matjari_store;
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'matjari_whatsapp' => 'required|string|max:20',
            'matjari_governorate' => 'required|string|max:100',
            'matjari_city' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'matjari_nearest_landmark' => 'nullable|string|max:255',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = session('matjari_cart_' . $store->id, []);
        if (empty($cart)) return back()->withErrors(['error' => 'السلة فارغة']);

        // حساب الإجمالي
        $items = []; $subtotal = 0;
        foreach ($cart as $id => $row) {
            $product = DB::table('products')->find($id);
            if (!$product) continue;
            $itemTotal = $product->price * $row['qty'];
            $items[] = ['product_id' => $id, 'name' => $product->name, 'qty' => $row['qty'], 'price' => $product->price, 'total' => $itemTotal];
            $subtotal += $itemTotal;
        }

        // إنشاء الطلب
        $orderId = DB::table('orders')->insertGetId([
            'matjari_store_id' => $store->id,
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'matjari_whatsapp' => $data['matjari_whatsapp'],
            'matjari_governorate' => $data['matjari_governorate'],
            'matjari_city' => $data['matjari_city'],
            'matjari_nearest_landmark' => $data['matjari_nearest_landmark'] ?? null,
            'matjari_payment_status' => 'pending',
            'matjari_shipping_status' => 'pending',
            'sub_total' => $subtotal,
            'grand_total' => $subtotal,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // حفظ بنود الطلب
        foreach ($items as $item) {
            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'qty_ordered' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['total'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // تفريغ السلة
        session()->forget('matjari_cart_' . $store->id);

        return redirect()->route('matjari.shop.checkout.success', [
            'store_slug' => $store->slug,
            'order' => $orderId,
        ]);
    }

    public function success(Request $request, $store_slug, $order)
    {
        $store = $request->_matjari_store;
        $order = DB::table('orders')->find($order);
        return view('matjari::shop.checkout.success', compact('store', 'order'));
    }
}
