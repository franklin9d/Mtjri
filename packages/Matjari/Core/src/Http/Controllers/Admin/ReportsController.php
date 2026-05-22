<?php
namespace Matjari\Core\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;

class ReportsController extends Controller
{
    public function index()
    {
        $reports = DB::table('matjari_reports')->latest()->paginate(20);
        return view('matjari::admin.reports.index', compact('reports'));
    }

    public function show($id)
    {
        $report = DB::table('matjari_reports')->find($id);
        return view('matjari::admin.reports.show', compact('report'));
    }

    public function resolve(Request $request, $id)
    {
        DB::table('matjari_reports')->where('id', $id)->update([
            'status' => 'resolved', 'admin_notes' => $request->notes, 'reviewed_at' => now()
        ]);
        return back()->with('success', 'تم حل البلاغ');
    }

    public function dismiss($id)
    {
        DB::table('matjari_reports')->where('id', $id)->update(['status' => 'dismissed', 'reviewed_at' => now()]);
        return back()->with('success', 'تم تجاهل البلاغ');
    }
}
