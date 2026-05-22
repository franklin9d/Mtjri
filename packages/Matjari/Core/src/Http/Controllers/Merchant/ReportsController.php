<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class ReportsController extends Controller
{
    public function index(Request $request) { return view('matjari::merchant.reports.index'); }
    
    public function sales(Request $request)
    {
        $store = $request->_matjari_store;
        $sales = DB::table('orders')
            ->where('matjari_store_id', $store->id)
            ->where('status', 'completed')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(grand_total) as revenue')
            ->groupBy('date')->orderBy('date', 'desc')->take(30)->get();
        return view('matjari::merchant.reports.sales', compact('sales'));
    }

    public function products(Request $request) { return view('matjari::merchant.reports.products'); }
    public function customers(Request $request) { return view('matjari::merchant.reports.customers'); }
}
