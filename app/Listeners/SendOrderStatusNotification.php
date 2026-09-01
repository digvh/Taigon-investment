<?php

namespace App\Listeners;

use App\Events\OrderStatusChanged;
use App\Jobs\SendOrderStatusUpdateEmail;
use Illuminate\Support\Facades\Log;

class SendOrderStatusNotification
{
    public function handle(OrderStatusChanged $event): void
    {
        try {
            SendOrderStatusUpdateEmail::dispatch($event->order, $event->oldStatus, $event->newStatus);
            Log::info('Order status update job dispatched', ['order_id' => $event->order->id]);
        } catch (\Exception $e) {
            Log::error('Failed to dispatch status update job', [
                'order_id' => $event->order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
