<?php

namespace Matjari\Core\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Services\AuditService;

class MerchantsController extends Controller
{
    protected AuditService $audit;

    public function __construct(AuditService $audit)
    {
        $this->audit = $audit;
    }

    public function index(Request $request)
    {
        $query = DB::table('users')
            ->leftJoin('matjari_stores', 'users.id', '=', 'matjari_stores.owner_id')
            ->select(
                'users.*',
                'matjari_stores.id as store_id',
                'matjari_stores.name as store_name',
                'matjari_stores.status as store_status'
            )
            ->whereNotNull('matjari_stores.id');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('users.name', 'like', '%' . $request->q . '%')
                  ->orWhere('users.email', 'like', '%' . $request->q . '%');
            });
        }

        $merchants = $query->paginate(30);
        return view('matjari::admin.merchants.index', compact('merchants'));
    }

    public function show($id)
    {
        $merchant = DB::table('users')->where('id', $id)->first();
        $stores = DB::table('matjari_stores')->where('owner_id', $id)->get();
        return view('matjari::admin.merchants.show', compact('merchant', 'stores'));
    }

    public function block($id)
    {
        DB::table('users')->where('id', $id)->update(['status' => 0]);
        return back()->with('success', 'تم حظر التاجر');
    }

    public function unblock($id)
    {
        DB::table('users')->where('id', $id)->update(['status' => 1]);
        return back()->with('success', 'تم رفع الحظر');
    }
}
