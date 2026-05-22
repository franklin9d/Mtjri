<?php
namespace Matjari\Core\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class StoreController extends Controller
{
    public function home(Request $request)
    {
        $store = $request->_matjari_store;
        if (!$store) abort(404, 'المتجر غير موجود');
        $products = DB::table('products')->where('matjari_store_id', $store->id)
            ->where('status', 1)->latest()->take(12)->get();
        return view('matjari::shop.home', compact('store', 'products'));
    }

    public function about(Request $request) { return view('matjari::shop.about', ['store' => $request->_matjari_store]); }
    public function contact(Request $request) { return view('matjari::shop.contact', ['store' => $request->_matjari_store]); }
    public function trackForm(Request $request) { return view('matjari::shop.track-form', ['store' => $request->_matjari_store]); }

    public function track(Request $request)
    {
        $data = $request->validate(['order_id' => 'required', 'phone' => 'required']);
        return redirect()->route('matjari.shop.track.order', [
            'store_slug' => $request->_matjari_store->slug,
            'order_id' => $data['order_id'],
            'phone' => $data['phone'],
        ]);
    }

    public function trackOrder(Request $request, $store_slug, $order_id, $phone)
    {
        $store = $request->_matjari_store;
        $order = DB::table('orders')->where('id', $order_id)
            ->where('matjari_store_id', $store->id)->first();
        return view('matjari::shop.track-result', compact('store', 'order'));
    }

    public function loginForm(Request $request) { return view('matjari::shop.auth.login', ['store' => $request->_matjari_store]); }
    public function login(Request $request) { return back(); }
    public function registerForm(Request $request) { return view('matjari::shop.auth.register', ['store' => $request->_matjari_store]); }
    public function register(Request $request) { return back(); }
}
