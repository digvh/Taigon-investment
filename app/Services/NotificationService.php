<?php

namespace App\Services;

use App\Models\Order;
use App\Jobs\SendOrderConfirmationEmail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    protected WhatsAppService $whatsappService;
    protected SmsService $smsService;

    public function __construct(WhatsAppService $whatsappService, SmsService $smsService)
    {
        $this->whatsappService = $whatsappService;
        $this->smsService = $smsService;
    }

    // Email (async via queue)
    public function sendOrderConfirmationEmail(Order $order): void
    {
        SendOrderConfirmationEmail::dispatch($order);
        Log::info('Order confirmation email queued', ['order_id' => $order->id]);
    }

    // WhatsApp (sync)
    public function sendWhatsAppOrderConfirmation(Order $order): void
    {
        try {
            $message = $this->buildOrderMessage($order);
            $this->whatsappService->sendMessage($order->phone, $message);
            Log::info('WhatsApp order confirmation sent', ['order_id' => $order->id]);
        } catch (\Exception $e) {
            Log::error('WhatsApp notification failed: ' . $e->getMessage(), ['order_id' => $order->id]);
        }
    }

    // SMS (sync)
    public function sendSmsOrderConfirmation(Order $order): void
    {
        try {
            $message = $this->buildOrderMessage($order);
            $this->smsService->sendMessage($order->phone, $message);
            Log::info('SMS order confirmation sent', ['order_id' => $order->id]);
        } catch (\Exception $e) {
            Log::error('SMS notification failed: ' . $e->getMessage(), ['order_id' => $order->id]);
        }
    }

    public function sendOrderStatusUpdate(Order $order, string $oldStatus, string $newStatus): void
    {
        // Email update (queued)
        \App\Jobs\SendOrderStatusUpdateEmail::dispatch($order, $oldStatus, $newStatus);

        // WhatsApp update if method allows
        if ($order->notification_method === 'whatsapp' || $order->notification_method === 'both') {
            $message = "Order #{$order->id} status updated from {$oldStatus} to {$newStatus}. Track: {$order->tracking_id}";
            $this->whatsappService->sendMessage($order->phone, $message);
        }

        // SMS update if method allows
        if ($order->notification_method === 'sms' || $order->notification_method === 'both') {
            $message = "Order #{$order->id} status: {$newStatus}. Track: {$order->tracking_id}";
            $this->smsService->sendMessage($order->phone, $message);
        }
    }

    protected function buildOrderMessage(Order $order): string
    {
        return "Order #{$order->id} placed successfully! Tracking ID: {$order->tracking_id}. Total: TShs {$order->total_amount}. Thank you for shopping with Taigon Investments!";
    }
}
