<?php
namespace Matjari\Core\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Governorate;

class GovernoratesController extends Controller
{
    public function index()
    {
        $governorates = Governorate::orderBy('sort_order')->get();
        return view('matjari::admin.governorates.index', compact('governorates'));
    }

    public function update(Request $request, Governorate $governorate)
    {
        $governorate->update($request->only(['name_ar', 'name_en', 'name_ku', 'is_active', 'sort_order']));
        return back()->with('success', 'تم تحديث المحافظة');
    }
}
