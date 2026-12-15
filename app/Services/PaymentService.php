<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentWebhookLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    public function isGatewayConfigured(?string $gateway = null): bool
    {
        $gateway = $gateway ?: (string) config('payments.default_gateway', 'unconfigured');
        if ($gateway === 'unconfigured' || $gateway === '') {
            return false;
        }

        $cfg = config("payments.providers.{$gateway}", []);
        return match ($gateway) {
            'azampay' => filled($cfg['client_id'] ?? null) && filled($cfg['client_secret'] ?? null),
            'selcom' => filled($cfg['api_key'] ?? null) && filled($cfg['api_secret'] ?? null),
            'pesapal' => filled($cfg['consumer_key'] ?? null) && filled($cfg['consumer_secret'] ?? null),
            default => false,
        };
    }

    public function initiatePayment(Order $order, string $method, ?string $channel = null, ?string $payerPhone = null): Payment
    {
        if (!array_key_exists($method, Payment::METHODS)) {
            throw new \InvalidArgumentException('Unsupported payment method.');
        }

        if ($method === Payment::METHOD_COD) {
            if (!config('payments.cod.enabled', true)) {
                throw new \RuntimeException('Cash on Delivery is currently disabled.');
            }
            $maxCod = config('payments.cod.max_amount');
            if ($maxCod !== null && (float) $order->total_amount > (float) $maxCod) {
                throw new \RuntimeException(
                    'Cash on Delivery is only permitted for orders up to TShs ' . number_format((float) $maxCod, 0) . '.'
                );
            }
        }

        $reference = 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        $gateway = (string) config('payments.default_gateway', 'unconfigured');

        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'transaction_reference' => $reference,
            'provider' => $method,
            'channel' => $channel,
            'payer_phone' => $payerPhone ?: $order->phone,
            'amount' => $order->total_amount,
            'currency' => config('payments.currency', 'TZS'),
            'status' => Payment::STATUS_PENDING,
            'gateway_response' => [
                'gateway' => $gateway,
                'gateway_configured' => $this->isGatewayConfigured($gateway),
                'initiated_at' => now()->toIso8601String(),
            ],
        ]);

        $order->update([
            'payment_method' => $method,
            'payment_status' => 'pending',
        ]);

        return $payment;
    }

    public function verifyPaymentWithProvider(Payment $payment): array
    {
        if ($payment->status === Payment::STATUS_PAID) {
            return [
                'verified' => true,
                'status' => Payment::STATUS_PAID,
                'message' => 'Payment is already verified as paid.',
            ];
        }

        if (in_array($payment->provider, [Payment::METHOD_COD, Payment::METHOD_BANK_TRANSFER], true)) {
            return [
                'verified' => false,
                'status' => $payment->status,
                'message' => 'This payment awaits manual verification once funds or cash are received.',
            ];
        }

        $gateway = (string) config('payments.default_gateway', 'unconfigured');
        if (!$this->isGatewayConfigured($gateway)) {
            Log::info('Server payment verification skipped: gateway not configured', [
                'payment_id' => $payment->id,
                'transaction_reference' => $payment->transaction_reference,
            ]);

            return [
                'verified' => false,
                'status' => $payment->status,
                'message' => 'Payment gateway API credentials are not configured yet. Payment remains pending.',
            ];
        }

        // When a concrete provider SDK/endpoint is configured, server-side status lookup runs here.
        return [
            'verified' => false,
            'status' => $payment->status,
            'message' => 'Awaiting payment confirmation callback from provider.',
        ];
    }

    public function handleSignedWebhook(string $provider, string $rawPayload, ?string $signature, array $payload): array
    {
        $secret = config("payments.providers.{$provider}.webhook_secret")
            ?: config('payments.providers.mobile_money.webhook_secret');

        if (empty($secret)) {
            PaymentWebhookLog::create([
                'provider' => $provider,
                'transaction_reference' => $payload['transaction_reference'] ?? null,
                'payload' => $payload,
                'signature_valid' => false,
                'processed' => false,
                'processing_note' => 'Webhook secret not configured',
            ]);

            return ['http_status' => 503, 'body' => ['message' => 'Webhook secret is not configured.']];
        }

        $cleanSig = preg_replace('/^sha256=/i', '', (string) $signature);
        $expectedSig = hash_hmac('sha256', $rawPayload, (string) $secret);

        if ($cleanSig === '' || !hash_equals($expectedSig, $cleanSig)) {
            PaymentWebhookLog::create([
                'provider' => $provider,
                'transaction_reference' => $payload['transaction_reference'] ?? null,
                'payload' => $payload,
                'signature_valid' => false,
                'processed' => false,
                'processing_note' => 'Invalid signature',
            ]);

            return ['http_status' => 401, 'body' => ['message' => 'Invalid webhook signature.']];
        }

        $txRef = (string) ($payload['transaction_reference'] ?? '');
        $eventId = (string) ($payload['event_id'] ?? ($txRef . ':' . ($payload['status'] ?? '')));
        $eventKey = $provider . ':' . $eventId;

        $txResult = DB::transaction(function () use ($provider, $eventKey, $txRef, $payload) {
            if (PaymentWebhookLog::where('event_key', $eventKey)->where('processed', true)->exists()) {
                return ['http_status' => 200, 'body' => ['status' => 'duplicate_ignored']];
            }

            $payment = Payment::where('transaction_reference', $txRef)->lockForUpdate()->first();
            if (!$payment) {
                PaymentWebhookLog::create([
                    'provider' => $provider,
                    'event_key' => $eventKey,
                    'transaction_reference' => $txRef,
                    'payload' => $payload,
                    'signature_valid' => true,
                    'processed' => false,
                    'processing_note' => 'Payment reference not found',
                ]);
                return ['http_status' => 404, 'body' => ['message' => 'Payment reference not found.']];
            }

            if ($payment->status === Payment::STATUS_PAID) {
                PaymentWebhookLog::firstOrCreate(
                    ['event_key' => $eventKey],
                    [
                        'provider' => $provider,
                        'transaction_reference' => $txRef,
                        'payload' => $payload,
                        'signature_valid' => true,
                        'processed' => true,
                        'processing_note' => 'Already marked paid (duplicate callback ignored)',
                    ]
                );
                return ['http_status' => 200, 'body' => ['status' => 'already_paid']];
            }

            if (isset($payload['amount']) && abs((float) $payload['amount'] - (float) $payment->amount) > 0.01) {
                PaymentWebhookLog::create([
                    'provider' => $provider,
                    'event_key' => $eventKey,
                    'transaction_reference' => $txRef,
                    'payload' => $payload,
                    'signature_valid' => true,
                    'processed' => false,
                    'processing_note' => 'Amount mismatch',
                ]);
                return ['http_status' => 422, 'body' => ['message' => 'Payment amount mismatch.']];
            }

            $incomingStatus = strtolower((string) ($payload['status'] ?? ''));
            $providerRef = $payload['provider_reference'] ?? null;

            if (in_array($incomingStatus, ['paid', 'success', 'completed'], true)) {
                $now = now();
                $payment->update([
                    'status' => Payment::STATUS_PAID,
                    'provider_reference' => $providerRef ?: $payment->provider_reference,
                    'paid_at' => $now,
                    'gateway_response' => array_merge($payment->gateway_response ?? [], ['webhook' => $payload]),
                ]);
                $payment->order()->update([
                    'payment_status' => 'paid',
                    'paid_at' => $now,
                ]);
                $note = 'Payment confirmed via signed webhook';
            } elseif (in_array($incomingStatus, ['failed', 'cancelled'], true)) {
                $newStatus = $incomingStatus === 'cancelled' ? Payment::STATUS_CANCELLED : Payment::STATUS_FAILED;
                $payment->update([
                    'status' => $newStatus,
                    'provider_reference' => $providerRef ?: $payment->provider_reference,
                    'failure_reason' => $payload['failure_reason'] ?? 'Payment declined by provider',
                    'gateway_response' => array_merge($payment->gateway_response ?? [], ['webhook' => $payload]),
                ]);
                $payment->order()->update(['payment_status' => 'failed']);
                $note = 'Payment marked failed/cancelled via signed webhook';
            } else {
                $note = 'Webhook logged without terminal state change';
            }

            PaymentWebhookLog::updateOrCreate(
                ['event_key' => $eventKey],
                [
                    'provider' => $provider,
                    'transaction_reference' => $txRef,
                    'payload' => $payload,
                    'signature_valid' => true,
                    'processed' => true,
                    'processing_note' => $note,
                ]
            );

            $result = ['http_status' => 200, 'body' => ['status' => 'processed', 'payment_status' => $payment->fresh()->status]];
            return $result;
        });

        if (($txResult['body']['status'] ?? '') === 'processed') {
            $freshPayment = Payment::with('order.user')->where('transaction_reference', $txRef)->first();
            if ($freshPayment && $freshPayment->order) {
                $notif = app(NotificationService::class);
                if ($freshPayment->status === Payment::STATUS_PAID) {
                    $notif->sendPaymentConfirmation($freshPayment->order, $freshPayment);
                } elseif (in_array($freshPayment->status, [Payment::STATUS_FAILED, Payment::STATUS_CANCELLED], true)) {
                    $notif->sendPaymentFailure($freshPayment->order, $freshPayment);
                }
            }
        }

        return $txResult;
    }

    public function confirmManuallyByAdmin(Payment $payment, ?string $providerRef = null): void
    {
        DB::transaction(function () use ($payment, $providerRef) {
            $locked = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === Payment::STATUS_PAID) {
                return;
            }
            $now = now();
            $locked->update([
                'status' => Payment::STATUS_PAID,
                'provider_reference' => $providerRef ?: $locked->provider_reference,
                'paid_at' => $now,
            ]);
            $locked->order()->update([
                'payment_status' => 'paid',
                'paid_at' => $now,
            ]);
        });

        $freshPayment = $payment->fresh(['order.user']);
        if ($freshPayment && $freshPayment->order && $freshPayment->status === Payment::STATUS_PAID) {
            app(NotificationService::class)->sendPaymentConfirmation($freshPayment->order, $freshPayment);
        }
    }

    public function markFailed(Payment $payment, ?string $reason = null): void
    {
        DB::transaction(function () use ($payment, $reason) {
            $locked = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === Payment::STATUS_PAID) {
                throw new \RuntimeException('Cannot mark an already paid transaction as failed.');
            }
            $locked->update([
                'status' => Payment::STATUS_FAILED,
                'failure_reason' => $reason ?: 'Marked failed by administrator',
            ]);
            $locked->order()->update(['payment_status' => 'failed']);
        });

        $freshPayment = $payment->fresh(['order.user']);
        if ($freshPayment && $freshPayment->order && $freshPayment->status === Payment::STATUS_FAILED) {
            app(NotificationService::class)->sendPaymentFailure($freshPayment->order, $freshPayment);
        }
    }

    public function updateRefund(Payment $payment, string $refundStatus, ?float $amount = null, ?string $reason = null): void
    {
        DB::transaction(function () use ($payment, $refundStatus, $amount, $reason) {
            $locked = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            if (!in_array($locked->status, [Payment::STATUS_PAID, Payment::STATUS_REFUND_PENDING], true)) {
                throw new \RuntimeException('Only paid transactions can be refunded.');
            }

            $refundAmount = $amount !== null ? min((float) $locked->amount, max(0.0, $amount)) : (float) $locked->amount;

            $locked->update([
                'status' => $refundStatus === 'refunded' ? Payment::STATUS_REFUNDED : Payment::STATUS_REFUND_PENDING,
                'refund_status' => $refundStatus,
                'refunded_amount' => $refundAmount,
                'refund_reason' => $reason,
                'refunded_at' => $refundStatus === 'refunded' ? now() : null,
            ]);

            $locked->order()->update([
                'payment_status' => $refundStatus === 'refunded' ? 'refunded' : 'refund_pending',
            ]);
        });
    }
}
