<?php
namespace Matjari\Core\Http\Controllers\Shop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\PaymentProof;

class PaymentProofController extends Controller
{
    public function show(Request $request, $store_slug, $order)
    {
        $store = $request->_matjari_store;
        $order = DB::table('orders')->find($order);
        return view('matjari::shop.payment-proof.show', compact('store', 'order'));
    }

    public function upload(Request $request, $store_slug, $order)
    {
        $request->validate([
            'proof_image' => 'required|image|max:5120',
            'amount' => 'required|numeric|min:0',
            'method' => 'required|string',
            'transaction_ref' => 'nullable|string|max:100',
        ]);

        $store = $request->_matjari_store;
        $path = $request->file('proof_image')->store('payment-proofs/' . $store->id, 'public');

        PaymentProof::create([
            'store_id' => $store->id,
            'order_id' => $order,
            'amount' => $request->amount,
            'method' => $request->method,
            'transaction_ref' => $request->transaction_ref,
            'image_path' => $path,
            'status' => 'pending',
            'uploaded_at' => now(),
        ]);

        return back()->with('success', 'تم رفع إثبات الدفع، سيتم مراجعته قريباً');
    }
}
