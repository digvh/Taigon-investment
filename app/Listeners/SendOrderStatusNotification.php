<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Log;

class SendOrderStatusNotification
{
    public function handle(OrderStatusChanged $event): void
    {
        try {
            app(NotificationService::class)->sendOrderStatusUpdate(
                $event->order,
                $event->oldStatus,
                $event->newStatus
            );
            Log::info('Order status update notification dispatched', ['order_id' => $event->order->id]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch status update notification', [
                'order_id' => $event->order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
