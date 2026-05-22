<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $stats = [
            'orders_today' => DB::table('orders')->where('matjari_store_id', $store->id)
                ->whereDate('created_at', today())->count(),
            'orders_total' => DB::table('orders')->where('matjari_store_id', $store->id)->count(),
            'revenue_month' => DB::table('orders')->where('matjari_store_id', $store->id)
                ->whereMonth('created_at', now()->month)->sum('grand_total') ?? 0,
            'products_total' => DB::table('products')->where('matjari_store_id', $store->id)->count(),
            'customers_total' => DB::table('customers')->where('matjari_store_id', $store->id)->count(),
        ];
        $recentOrders = DB::table('orders')->where('matjari_store_id', $store->id)
            ->latest()->take(10)->get();
        return view('matjari::merchant.dashboard.index', compact('store', 'stats', 'recentOrders'));
    }

    public function widgets(Request $request)
    {
        return response()->json(['ok' => true]);
    }
}
