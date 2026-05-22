<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Governorate;

class StoreSettingsController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $governorates = Governorate::active()->orderBy('sort_order')->get();
        return view('matjari::merchant.settings.index', compact('store', 'governorates'));
    }

    public function update(Request $request)
    {
        $store = $request->_matjari_store;
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'whatsapp_number' => 'required|string|max:20',
            'phone_number' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'governorate_id' => 'required|exists:matjari_governorates,id',
            'primary_color' => 'nullable|string|max:7',
            'secondary_color' => 'nullable|string|max:7',
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
        ]);
        $store->update($data);
        return back()->with('success', 'تم حفظ الإعدادات');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate(['logo' => 'required|image|max:2048']);
        $store = $request->_matjari_store;
        $path = $request->file('logo')->store('stores/' . $store->id . '/logo', 'public');
        $store->update(['logo' => $path]);
        return back()->with('success', 'تم رفع الشعار');
    }

    public function uploadCover(Request $request)
    {
        $request->validate(['cover' => 'required|image|max:5120']);
        $store = $request->_matjari_store;
        $path = $request->file('cover')->store('stores/' . $store->id . '/cover', 'public');
        $store->update(['cover_image' => $path]);
        return back()->with('success', 'تم رفع الغلاف');
    }
}
