<?php
namespace Matjari\Core\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function show(Request $request, $store_slug, $category_slug)
    {
        $store = $request->_matjari_store;
        $category = DB::table('categories')
            ->where('matjari_store_id', $store->id)
            ->where('slug', $category_slug)->first();
        if (!$category) abort(404);
        $products = DB::table('products')
            ->join('product_categories', 'products.id', '=', 'product_categories.product_id')
            ->where('product_categories.category_id', $category->id)
            ->where('products.status', 1)
            ->select('products.*')->paginate(24);
        return view('matjari::shop.category.show', compact('store', 'category', 'products'));
    }
}
