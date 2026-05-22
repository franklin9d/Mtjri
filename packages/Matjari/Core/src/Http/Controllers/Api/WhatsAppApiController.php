<?php
namespace Matjari\Core\Http\Controllers\Api;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\Store;
use Matjari\Core\Services\WhatsAppService;

class WhatsAppApiController extends Controller
{
    public function generateLink(Request $request, WhatsAppService $wa)
    {
        $data = $request->validate(['phone' => 'required', 'message' => 'nullable|string']);
        return response()->json(['link' => $wa->generateLink($data['phone'], $data['message'] ?? null)]);
    }

    public function orderMessage(Request $request, WhatsAppService $wa)
    {
        $store = Store::findOrFail($request->store_id);
        return response()->json(['message' => $wa->generateOrderMessage($store, $request->all())]);
    }
}
