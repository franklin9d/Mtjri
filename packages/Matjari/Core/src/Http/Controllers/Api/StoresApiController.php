<?php
namespace Matjari\Core\Http\Controllers\Api;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Store;

class StoresApiController extends Controller
{
    public function index(Request $request)
    {
        $stores = Store::active()->with(['governorate', 'plan'])
            ->when($request->governorate, fn($q,$g) => $q->where('governorate_id', $g))
            ->paginate(24);
        return response()->json($stores);
    }

    public function show($slug)
    {
        $store = Store::active()->where('slug', $slug)->firstOrFail();
        return response()->json($store);
    }

    public function products($slug)
    {
        $store = Store::active()->where('slug', $slug)->firstOrFail();
        $products = DB::table('products')->where('matjari_store_id', $store->id)
            ->where('status', 1)->paginate(24);
        return response()->json($products);
    }
}
