<?php
namespace Matjari\Core\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class CartController extends Controller
{
    protected function cartKey($store) { return 'matjari_cart_' . $store->id; }

    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $cart = session($this->cartKey($store), []);
        $items = [];
        $total = 0;
        foreach ($cart as $id => $row) {
            $product = DB::table('products')->find($id);
            if (!$product) continue;
            $subtotal = $product->price * $row['qty'];
            $items[] = compact('product', 'subtotal') + ['qty' => $row['qty']];
            $total += $subtotal;
        }
        return view('matjari::shop.cart.index', compact('store', 'items', 'total'));
    }

    public function add(Request $request)
    {
        $data = $request->validate(['product_id' => 'required|integer', 'qty' => 'required|integer|min:1']);
        $store = $request->_matjari_store;
        $cart = session($this->cartKey($store), []);
        $cart[$data['product_id']] = ['qty' => ($cart[$data['product_id']]['qty'] ?? 0) + $data['qty']];
        session([$this->cartKey($store) => $cart]);
        return back()->with('success', 'تمت إضافة المنتج للسلة');
    }

    public function update(Request $request, $item)
    {
        $store = $request->_matjari_store;
        $cart = session($this->cartKey($store), []);
        if (isset($cart[$item])) $cart[$item]['qty'] = max(1, (int)$request->qty);
        session([$this->cartKey($store) => $cart]);
        return back()->with('success', 'تم تحديث الكمية');
    }

    public function remove(Request $request, $item)
    {
        $store = $request->_matjari_store;
        $cart = session($this->cartKey($store), []);
        unset($cart[$item]);
        session([$this->cartKey($store) => $cart]);
        return back()->with('success', 'تم حذف المنتج');
    }

    public function clear(Request $request)
    {
        session()->forget($this->cartKey($request->_matjari_store));
        return back()->with('success', 'تم تفريغ السلة');
    }
}
