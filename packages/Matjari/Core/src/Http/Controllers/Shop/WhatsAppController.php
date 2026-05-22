<?php
namespace Matjari\Core\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Services\WhatsAppService;

class WhatsAppController extends Controller
{
    public function checkout(Request $request)
    {
        $store = $request->_matjari_store;
        return view('matjari::shop.whatsapp.checkout', compact('store'));
    }

    public function generateLink(Request $request, WhatsAppService $wa)
    {
        $store = $request->_matjari_store;
        $cart = session('matjari_cart_' . $store->id, []);
        $products = [];
        $total = 0;
        foreach ($cart as $id => $row) {
            $product = DB::table('products')->find($id);
            if (!$product) continue;
            $subtotal = $product->price * $row['qty'];
            $products[] = ['name' => $product->name, 'qty' => $row['qty'], 'subtotal' => $subtotal];
            $total += $subtotal;
        }

        $data = $request->validate([
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'governorate' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'landmark' => 'nullable|string',
            'notes' => 'nullable|string',
            'payment_method' => 'nullable|string',
        ]);
        $data['products'] = $products;
        $data['total'] = $total;
        $data['payment_method'] = $data['payment_method'] ?? 'الدفع عند الاستلام';

        $message = $wa->generateOrderMessage($store, $data);
        $link = $wa->generateLink($store->whatsapp_number, $message);

        return redirect($link);
    }
}
