<?php
namespace Matjari\Core\Http\Controllers\Merchant;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Governorate;
use Matjari\Core\Models\StoreShippingZone;

class ShippingController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->_matjari_store;
        $governorates = Governorate::active()->orderBy('sort_order')->get();
        $zones = StoreShippingZone::where('store_id', $store->id)->get()->keyBy('governorate_id');
        return view('matjari::merchant.shipping.index', compact('store', 'governorates', 'zones'));
    }

    public function update(Request $request) { return back()->with('success', 'تم تحديث إعدادات الشحن'); }

    public function storeZone(Request $request)
    {
        $store = $request->_matjari_store;
        $data = $request->validate([
            'governorate_id' => 'required|exists:matjari_governorates,id',
            'shipping_cost' => 'required|numeric|min:0',
            'estimated_days_min' => 'required|integer|min:1',
            'estimated_days_max' => 'required|integer|min:1',
            'is_enabled' => 'boolean',
        ]);
        $data['store_id'] = $store->id;
        StoreShippingZone::updateOrCreate(
            ['store_id' => $store->id, 'governorate_id' => $data['governorate_id']],
            $data
        );
        return back()->with('success', 'تم حفظ منطقة الشحن');
    }

    public function updateZone(Request $request, StoreShippingZone $zone)
    {
        $zone->update($request->all());
        return back()->with('success', 'تم التحديث');
    }

    public function deleteZone(StoreShippingZone $zone)
    {
        $zone->delete();
        return back()->with('success', 'تم الحذف');
    }
}
