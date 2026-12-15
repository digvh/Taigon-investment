<?php

namespace App\Services;

use App\Jobs\SendOrderConfirmationEmail;
use App\Jobs\SendOrderStatusUpdateEmail;
use App\Mail\CustomerNotificationMail;
use App\Models\NotificationLog;
use App\Models\NotificationSetting;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function __construct(
        protected WhatsAppService $whatsappService,
        protected SmsService $smsService
    ) {}

    public function getChannelStatus(): array
    {
        $smsConfigured = filled(config('services.africastalking.api_key'))
            && filled(config('services.africastalking.username'));

        $whatsappConfigured = filled(config('services.whatsapp.access_token'))
            && filled(config('services.whatsapp.phone_number_id'));

        $emailConfigured = filled(config('mail.default'));

        return [
            'email' => [
                'label' => 'Email (Laravel Mail / Queue)',
                'configured' => $emailConfigured,
                'enabled' => NotificationSetting::isEnabled('channel.email.enabled', true),
                'driver' => config('mail.default', 'log'),
            ],
            'sms' => [
                'label' => 'SMS (Africa\'s Talking)',
                'configured' => $smsConfigured,
                'enabled' => NotificationSetting::isEnabled('channel.sms.enabled', true),
                'driver' => 'africastalking',
            ],
            'whatsapp' => [
                'label' => 'WhatsApp (Meta Cloud API)',
                'configured' => $whatsappConfigured,
                'enabled' => NotificationSetting::isEnabled('channel.whatsapp.enabled', true),
                'driver' => 'whatsapp_cloud_api',
            ],
        ];
    }

    public function isSmsConfigured(): bool
    {
        return filled(config('services.africastalking.api_key'))
            && filled(config('services.africastalking.username'));
    }

    public function isWhatsAppConfigured(): bool
    {
        return filled(config('services.whatsapp.access_token'))
            && filled(config('services.whatsapp.phone_number_id'));
    }

    public function sendOrderConfirmation(Order $order): void
    {
        $dedupBase = "order:{$order->id}:confirmation";
        $details = [
            'Tracking ID' => $order->tracking_id,
            'Total' => 'TShs ' . number_format($order->total_amount, 0),
            'Payment Method' => ucwords(str_replace('_', ' ', (string) $order->payment_method)),
            'Estimated Delivery' => $order->estimated_delivery_date ? $order->estimated_delivery_date->format('M d, Y') : '2-4 business days',
        ];
        $msg = "Order #{$order->id} placed! Tracking ID: {$order->tracking_id}. Total: TShs " . number_format($order->total_amount, 0) . '. Thank you for shopping with Taigon Investments.';

        $this->notifyChannels(
            eventType: 'order_confirmation',
            dedupBase: $dedupBase,
            notifiable: $order,
            user: $order->user,
            preferredMethod: $order->notification_method ?? 'email',
            email: $order->email,
            phone: $order->phone,
            subject: "Order Confirmation #{$order->tracking_id} - Taigon Investments",
            heading: "Thank you, {$order->first_name}! Your order has been received.",
            message: $msg,
            actionUrl: route('customer.orders.show', $order->id),
            actionLabel: 'View Order',
            details: $details,
            legacyEmailDispatch: fn () => SendOrderConfirmationEmail::dispatch($order)
        );
    }

    // Preserved legacy wrappers (now deduplicated via sendOrderConfirmation)
    public function sendOrderConfirmationEmail(Order $order): void
    {
        $this->sendOrderConfirmation($order);
    }

    public function sendWhatsAppOrderConfirmation(Order $order): void
    {
        // Handled through unified deduplicated notifyChannels
    }

    public function sendSmsOrderConfirmation(Order $order): void
    {
        // Handled through unified deduplicated notifyChannels
    }

    public function sendPaymentConfirmation(Order $order, Payment $payment): void
    {
        $msg = "Payment confirmed for Order #{$order->tracking_id}. Reference: {$payment->transaction_reference}. Amount: {$payment->currency} " . number_format($payment->amount, 0) . '.';
        $this->notifyChannels(
            eventType: 'payment_confirmation',
            dedupBase: "payment:{$payment->id}:paid",
            notifiable: $payment,
            user: $order->user,
            preferredMethod: $order->notification_method ?? 'email',
            email: $order->email,
            phone: $payment->payer_phone ?: $order->phone,
            subject: "Payment Confirmed ({$payment->transaction_reference}) - Taigon Investments",
            heading: 'Payment Confirmed',
            message: $msg,
            actionUrl: route('customer.payments.receipt', $payment),
            actionLabel: 'View Payment Receipt',
            details: [
                'Transaction Ref' => $payment->transaction_reference,
                'Order Tracking ID' => $order->tracking_id,
                'Amount Paid' => $payment->currency . ' ' . number_format($payment->amount, 0),
                'Method' => $payment->method_label,
            ]
        );
    }

    public function sendPaymentFailure(Order $order, Payment $payment): void
    {
        $reason = $payment->failure_reason ?: 'Payment could not be completed.';
        $msg = "Payment failed for Order #{$order->tracking_id} ({$payment->transaction_reference}). Reason: {$reason} Please retry from your account.";
        $this->notifyChannels(
            eventType: 'payment_failure',
            dedupBase: "payment:{$payment->id}:failed",
            notifiable: $payment,
            user: $order->user,
            preferredMethod: $order->notification_method ?? 'email',
            email: $order->email,
            phone: $payment->payer_phone ?: $order->phone,
            subject: "Payment Failed ({$payment->transaction_reference}) - Taigon Investments",
            heading: 'Payment Verification Failed',
            message: $msg,
            actionUrl: route('customer.payments.show', $payment),
            actionLabel: 'Retry Payment',
            details: [
                'Transaction Ref' => $payment->transaction_reference,
                'Order Tracking ID' => $order->tracking_id,
                'Reason' => $reason,
            ]
        );
    }

    public function sendOrderStatusUpdate(Order $order, string $oldStatus, string $newStatus): void
    {
        $eventType = match ($newStatus) {
            Order::STATUS_PROCESSING => 'order_processing',
            Order::STATUS_SHIPPED => 'order_shipped',
            Order::STATUS_DELIVERED, Order::STATUS_COMPLETED => 'order_delivered',
            default => 'order_status_' . strtolower($newStatus),
        };

        $msg = "Order #{$order->tracking_id} update: status changed from {$oldStatus} to {$newStatus}.";
        $this->notifyChannels(
            eventType: $eventType,
            dedupBase: "order:{$order->id}:status:{$newStatus}",
            notifiable: $order,
            user: $order->user,
            preferredMethod: $order->notification_method ?? 'email',
            email: $order->email,
            phone: $order->phone,
            subject: "Order #{$order->tracking_id} is now {$newStatus} - Taigon Investments",
            heading: "Order Status: {$newStatus}",
            message: $msg,
            actionUrl: route('orders.track'),
            actionLabel: 'Track Order',
            details: [
                'Tracking ID' => $order->tracking_id,
                'Previous Status' => $oldStatus,
                'Current Status' => $newStatus,
            ],
            legacyEmailDispatch: fn () => SendOrderStatusUpdateEmail::dispatch($order, $oldStatus, $newStatus)
        );
    }

    public function sendQuotationSent(Quotation $quotation): void
    {
        $msg = "Your Taigon Investments quotation {$quotation->reference_number} is ready. Total quoted: TShs " . number_format($quotation->total_amount, 0) . '.';
        $url = route('quotations.show', ['quotation' => $quotation->id, 'token' => $quotation->access_token]);

        $this->notifyChannels(
            eventType: 'quotation_sent',
            dedupBase: "quotation:{$quotation->id}:quoted:" . ($quotation->sent_at?->timestamp ?? $quotation->updated_at?->timestamp ?? 0),
            notifiable: $quotation,
            user: $quotation->user,
            preferredMethod: 'both',
            email: $quotation->email,
            phone: $quotation->phone,
            subject: "Quotation {$quotation->reference_number} Ready - Taigon Investments",
            heading: "Formal Quotation {$quotation->reference_number}",
            message: $msg,
            actionUrl: $url,
            actionLabel: 'Review & Accept Quotation',
            details: [
                'Reference #' => $quotation->reference_number,
                'Organization' => $quotation->organization_name,
                'Quoted Total' => 'TShs ' . number_format($quotation->total_amount, 0),
                'Valid Until' => $quotation->valid_until ? $quotation->valid_until->format('M d, Y') : 'See quote',
            ]
        );
    }

    public function sendServiceAppointment(ServiceRequest $sr): void
    {
        $slot = $sr->preferred_date ? $sr->preferred_date->format('M d, Y') . ' ' . $sr->preferred_time : 'To be confirmed';
        $msg = "IT Service Booking {$sr->reference_number} ({$sr->category_label}) is {$sr->status_label}. Technician: {$sr->assigned_technician_display}. Slot: {$slot}.";
        $url = route('services.show', ['serviceRequest' => $sr->id, 'token' => $sr->access_token]);

        $this->notifyChannels(
            eventType: 'service_appointment',
            dedupBase: "service:{$sr->id}:appointment:{$sr->status}:" . ($sr->preferred_date?->format('Ymd') ?? 'flex'),
            notifiable: $sr,
            user: $sr->user,
            preferredMethod: 'both',
            email: $sr->email,
            phone: $sr->phone,
            subject: "Service Appointment {$sr->reference_number} - Taigon Investments",
            heading: "IT Service Update: {$sr->reference_number}",
            message: $msg,
            actionUrl: $url,
            actionLabel: 'Track Service Job',
            details: [
                'Service Ref' => $sr->reference_number,
                'Category' => $sr->category_label,
                'Technician' => $sr->assigned_technician_display,
                'Appointment' => $slot,
                'Estimated Cost' => $sr->estimated_cost !== null ? 'TShs ' . number_format($sr->estimated_cost, 0) : 'Pending diagnosis',
            ]
        );
    }

    public function sendServiceCompletion(ServiceRequest $sr): void
    {
        $cost = $sr->actual_cost ?? $sr->estimated_cost;
        $msg = "Your IT service job {$sr->reference_number} ({$sr->category_label}) is completed." . ($cost !== null ? ' Total: TShs ' . number_format($cost, 0) . '.' : '');
        $url = route('services.show', ['serviceRequest' => $sr->id, 'token' => $sr->access_token]);

        $this->notifyChannels(
            eventType: 'service_completed',
            dedupBase: "service:{$sr->id}:completed",
            notifiable: $sr,
            user: $sr->user,
            preferredMethod: 'both',
            email: $sr->email,
            phone: $sr->phone,
            subject: "IT Service Completed ({$sr->reference_number}) - Taigon Investments",
            heading: 'Your IT Service Job is Complete',
            message: $msg,
            actionUrl: $url,
            actionLabel: 'View Service Summary',
            details: [
                'Service Ref' => $sr->reference_number,
                'Category' => $sr->category_label,
                'Technician' => $sr->assigned_technician_display,
                'Final Cost' => $cost !== null ? 'TShs ' . number_format($cost, 0) : 'N/A',
            ]
        );
    }

    protected function notifyChannels(
        string $eventType,
        string $dedupBase,
        object $notifiable,
        ?User $user,
        string $preferredMethod,
        ?string $email,
        ?string $phone,
        string $subject,
        string $heading,
        string $message,
        ?string $actionUrl = null,
        ?string $actionLabel = null,
        array $details = [],
        ?callable $legacyEmailDispatch = null
    ): void {
        if (!NotificationSetting::isEnabled("event.{$eventType}", true)) {
            return;
        }

        $channels = [];
        $method = strtolower($preferredMethod ?: 'email');

        if (in_array($method, ['email', 'both'], true) && $email && (!$user || $user->notify_email)) {
            $channels[] = 'email';
        }
        if (in_array($method, ['sms', 'both'], true) && $phone && (!$user || $user->notify_sms)) {
            $channels[] = 'sms';
        }
        if (in_array($method, ['whatsapp', 'both'], true) && $phone && (!$user || $user->notify_whatsapp)) {
            $channels[] = 'whatsapp';
        }

        foreach (array_unique($channels) as $channel) {
            if (!NotificationSetting::isEnabled("channel.{$channel}.enabled", true)) {
                continue;
            }

            $dedupKey = "{$dedupBase}:{$channel}";
            if (NotificationLog::where('dedup_key', $dedupKey)->exists()) {
                continue;
            }

            $recipient = $channel === 'email' ? (string) $email : (string) $phone;
            try {
                $log = NotificationLog::create([
                    'dedup_key' => $dedupKey,
                    'event_type' => $eventType,
                    'channel' => $channel,
                    'recipient' => $recipient,
                    'subject' => $channel === 'email' ? $subject : null,
                    'message' => $message,
                    'status' => 'queued',
                    'notifiable_type' => get_class($notifiable),
                    'notifiable_id' => $notifiable->id ?? null,
                ]);
            } catch (QueryException $e) {
                // Concurrent duplicate prevented cleanly by unique dedup_key constraint
                continue;
            }

            $this->deliverSingle(
                $log,
                $channel,
                $recipient,
                $subject,
                $heading,
                $message,
                $actionUrl,
                $actionLabel,
                $details,
                $legacyEmailDispatch
            );
        }
    }

    protected function deliverSingle(
        NotificationLog $log,
        string $channel,
        string $recipient,
        string $subject,
        string $heading,
        string $message,
        ?string $actionUrl,
        ?string $actionLabel,
        array $details,
        ?callable $legacyEmailDispatch = null
    ): void {
        try {
            if ($channel === 'email') {
                if ($legacyEmailDispatch) {
                    $legacyEmailDispatch();
                } else {
                    Mail::to($recipient)->queue(new CustomerNotificationMail(
                        $subject,
                        $heading,
                        $message,
                        $actionUrl,
                        $actionLabel,
                        $details
                    ));
                }

                $log->update(['status' => 'queued', 'sent_at' => now()]);
                return;
            }

            if ($channel === 'sms') {
                if (!$this->isSmsConfigured()) {
                    $log->update([
                        'status' => 'skipped_unconfigured',
                        'error_message' => 'SMS provider credentials (AFRICA_TALKING_API_KEY) not configured.',
                    ]);
                    return;
                }

                $result = $this->smsService->sendMessage($recipient, $message);
                $log->update([
                    'status' => $result ? 'sent' : 'failed',
                    'error_message' => $result ? null : 'SMS dispatch returned false.',
                    'sent_at' => $result ? now() : null,
                ]);
                return;
            }

            if ($channel === 'whatsapp') {
                if (!$this->isWhatsAppConfigured()) {
                    $log->update([
                        'status' => 'skipped_unconfigured',
                        'error_message' => 'WhatsApp Cloud API credentials not configured.',
                    ]);
                    return;
                }

                $result = $this->whatsappService->sendMessage($recipient, $message);
                $log->update([
                    'status' => $result ? 'sent' : 'failed',
                    'error_message' => $result ? null : 'WhatsApp API dispatch returned false.',
                    'sent_at' => $result ? now() : null,
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning("Notification delivery error on {$channel}: " . $e->getMessage());
            $log->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
        }
    }
}
