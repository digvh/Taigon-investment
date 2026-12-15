<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

    public function history()
    {
        $payments = Payment::with('order')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        $this->authorizePayment($payment);
        $payment->load('order.items');
        $gatewayConfigured = $this->paymentService->isGatewayConfigured();
        $bankDetails = config('payments.bank_transfer');

        return view('payments.show', compact('payment', 'gatewayConfigured', 'bankDetails'));
    }

    public function initiate(Request $request, Order $order)
    {
        if ((int) $order->user_id !== (int) Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('customer.orders.show', $order->id)
                ->with('info', 'This order is already paid.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(Payment::METHODS))],
            'payment_channel' => ['nullable', Rule::in(array_keys(Payment::MOBILE_CHANNELS))],
            'payer_phone' => 'nullable|string|max:30',
        ]);

        try {
            $payment = $this->paymentService->initiatePayment(
                $order,
                $validated['payment_method'],
                $validated['payment_channel'] ?? null,
                $validated['payer_phone'] ?? null
            );

            return redirect()->route('customer.payments.show', $payment)
                ->with('success', "Payment reference {$payment->transaction_reference} initiated.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function verify(Payment $payment)
    {
        $this->authorizePayment($payment);
        $result = $this->paymentService->verifyPaymentWithProvider($payment);

        $flashType = $result['verified'] ? 'success' : 'info';
        return back()->with($flashType, $result['message']);
    }

    public function receipt(Request $request, Payment $payment)
    {
        $this->authorizePayment($payment);
        $payment->load('order.items.product');

        if ($request->boolean('download')) {
            $html = view('payments.receipt', ['payment' => $payment, 'isDownload' => true])->render();
            $filename = 'taigon-receipt-' . $payment->transaction_reference . '.html';
            return response($html, 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        }

        return view('payments.receipt', ['payment' => $payment, 'isDownload' => false]);
    }

    public function webhook(Request $request, string $provider)
    {
        $rawPayload = $request->getContent();
        $signature = $request->header('X-Webhook-Signature') ?? $request->header('X-Signature');
        $payload = $request->all();

        $result = $this->paymentService->handleSignedWebhook($provider, $rawPayload, $signature, $payload);

        return response()->json($result['body'], $result['http_status']);
    }

    protected function authorizePayment(Payment $payment): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if (!$user || ((int) $payment->user_id !== (int) $user->id && !$user->isAdmin())) {
            abort(403);
        }
    }
}
