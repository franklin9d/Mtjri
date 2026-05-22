<?php
namespace Matjari\Core\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $query = DB::table('products')->where('matjari_store_id', $store->id)->where('status', 1);
        if ($request->filled('q')) $query->where('name', 'like', '%' . $request->q . '%');
        if ($request->filled('min_price')) $query->where('price', '>=', $request->min_price);
        if ($request->filled('max_price')) $query->where('price', '<=', $request->max_price);
        $products = $query->paginate(24);
        return view('matjari::shop.products.index', compact('store', 'products'));
    }

    public function show(Request $request, $store_slug, $product_slug)
    {
        $store = $request->_matjari_store;
        $product = DB::table('products')->where('matjari_store_id', $store->id)
            ->where('url_key', $product_slug)->first();
        if (!$product) abort(404);
        return view('matjari::shop.products.show', compact('store', 'product'));
    }

    public function search(Request $request) { return $this->index($request); }
}
