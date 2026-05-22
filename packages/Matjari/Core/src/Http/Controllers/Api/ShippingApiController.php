<?php
namespace Matjari\Core\Http\Controllers\Api;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\StoreShippingZone;

class ShippingApiController extends Controller
{
    public function calculate(Request $request)
    {
        $data = $request->validate([
            'store_id' => 'required|integer',
            'governorate_id' => 'required|integer',
        ]);
        $zone = StoreShippingZone::where('store_id', $data['store_id'])
            ->where('governorate_id', $data['governorate_id'])
            ->where('is_enabled', true)->first();
        if (!$zone) return response()->json(['cost' => 0, 'available' => false]);
        return response()->json([
            'available' => true,
            'cost' => $zone->shipping_cost,
            'estimated_days_min' => $zone->estimated_days_min,
            'estimated_days_max' => $zone->estimated_days_max,
        ]);
    }
}
