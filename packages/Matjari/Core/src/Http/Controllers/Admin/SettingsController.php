<?php
namespace Matjari\Core\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\StoreSetting;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = StoreSetting::whereNull('store_id')->get()->pluck('value', 'key');
        return view('matjari::admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token', '_method') as $key => $value) {
            StoreSetting::set($key, $value, null);
        }
        return back()->with('success', 'تم تحديث الإعدادات');
    }
}
