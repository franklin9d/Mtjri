<?php

namespace Matjari\Core\Http\Controllers\Admin;

use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Store;
use Matjari\Core\Models\PaymentProof;
use Matjari\Core\Models\AuditLog;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->buildStats();
        $recentStores = Store::latest()->take(10)->get();
        $pendingProofs = PaymentProof::where('status', 'pending')->count();
        $recentLogs = AuditLog::latest()->take(20)->get();

        return view('matjari::admin.dashboard.index', compact('stats', 'recentStores', 'pendingProofs', 'recentLogs'));
    }

    public function stats()
    {
        return response()->json($this->buildStats());
    }

    protected function buildStats(): array
    {
        return [
            'stores_total'      => Store::count(),
            'stores_active'     => Store::where('status', 'active')->count(),
            'stores_pending'    => Store::where('status', 'pending')->count(),
            'stores_suspended'  => Store::where('status', 'suspended')->count(),
            'orders_total'      => DB::table('orders')->count(),
            'orders_today'      => DB::table('orders')->whereDate('created_at', today())->count(),
            'revenue_total'     => DB::table('orders')->where('status', 'completed')->sum('grand_total') ?? 0,
            'revenue_month'     => DB::table('orders')
                ->where('status', 'completed')
                ->whereMonth('created_at', now()->month)
                ->sum('grand_total') ?? 0,
            'products_total'    => DB::table('products')->count(),
            'customers_total'   => DB::table('customers')->count(),
            'payment_proofs_pending' => PaymentProof::where('status', 'pending')->count(),
        ];
    }
}
