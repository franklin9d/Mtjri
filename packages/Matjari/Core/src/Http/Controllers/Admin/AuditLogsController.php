<?php
namespace Matjari\Core\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\AuditLog;

class AuditLogsController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::query();
        if ($request->filled('action')) $query->where('action', 'like', '%' . $request->action . '%');
        if ($request->filled('actor_id')) $query->where('actor_id', $request->actor_id);
        if ($request->filled('store_id')) $query->where('store_id', $request->store_id);
        $logs = $query->latest()->paginate(50);
        return view('matjari::admin.audit-logs.index', compact('logs'));
    }

    public function show(AuditLog $log)
    {
        return view('matjari::admin.audit-logs.show', compact('log'));
    }
}
