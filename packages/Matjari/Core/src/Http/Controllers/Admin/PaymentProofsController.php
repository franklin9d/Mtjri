<?php
namespace Matjari\Core\Http\Controllers\Admin;
use Illuminate\Http\Request;
use Matjari\Core\Http\Controllers\Controller;
use Matjari\Core\Models\PaymentProof;
use Matjari\Core\Services\AuditService;

class PaymentProofsController extends Controller
{
    public function index(Request $request)
    {
        $query = PaymentProof::with(['store', 'order']);
        if ($request->filled('status')) $query->where('status', $request->status);
        $proofs = $query->latest()->paginate(20);
        return view('matjari::admin.payment-proofs.index', compact('proofs'));
    }

    public function show(PaymentProof $proof)
    {
        return view('matjari::admin.payment-proofs.show', compact('proof'));
    }

    public function approve(PaymentProof $proof, AuditService $audit)
    {
        $proof->update(['status' => 'approved', 'reviewed_at' => now(), 'reviewed_by' => auth()->id()]);
        $audit->log('payment_proof.approved', $proof);
        return back()->with('success', 'تم اعتماد إثبات الدفع');
    }

    public function reject(Request $request, PaymentProof $proof, AuditService $audit)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $proof->update(['status' => 'rejected', 'rejection_reason' => $request->reason,
            'reviewed_at' => now(), 'reviewed_by' => auth()->id()]);
        $audit->log('payment_proof.rejected', $proof, [], [], $request->reason);
        return back()->with('success', 'تم رفض إثبات الدفع');
    }
}
