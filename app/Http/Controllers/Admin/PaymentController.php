<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    public function index(Request $request)
    {
        $query = Payment::with(['order', 'user']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('provider') && $request->provider !== 'all') {
            $query->where('provider', $request->provider);
        }

        $payments = $query->latest()->paginate(20);

        $summary = [
            'paid_total' => (float) Payment::where('status', Payment::STATUS_PAID)->sum('amount'),
            'pending_count' => Payment::whereIn('status', [Payment::STATUS_PENDING, Payment::STATUS_PROCESSING])->count(),
            'failed_count' => Payment::where('status', Payment::STATUS_FAILED)->count(),
            'refunded_total' => (float) Payment::where('status', Payment::STATUS_REFUNDED)->sum('refunded_amount'),
        ];

        return view('admin.payments.index', compact('payments', 'summary'));
    }

    public function confirm(Request $request, Payment $payment)
    {
        $request->validate([
            'provider_reference' => 'nullable|string|max:120',
        ]);

        $this->paymentService->confirmManuallyByAdmin($payment, $request->provider_reference);

        return back()->with('success', "Payment {$payment->transaction_reference} confirmed as paid.");
    }

    public function fail(Request $request, Payment $payment)
    {
        $request->validate([
            'failure_reason' => 'nullable|string|max:255',
        ]);

        try {
            $this->paymentService->markFailed($payment, $request->failure_reason);
            return back()->with('info', "Payment {$payment->transaction_reference} marked as failed.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function refund(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'refund_status' => 'required|in:refund_pending,refunded',
            'refunded_amount' => 'nullable|numeric|min:0',
            'refund_reason' => 'nullable|string|max:500',
        ]);

        try {
            $this->paymentService->updateRefund(
                $payment,
                $validated['refund_status'],
                $validated['refunded_amount'] !== null ? (float) $validated['refunded_amount'] : null,
                $validated['refund_reason'] ?? null
            );

            return back()->with('success', "Refund status updated for {$payment->transaction_reference}.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
