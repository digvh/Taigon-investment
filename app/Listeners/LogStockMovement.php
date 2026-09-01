<?php

namespace App\Listeners;

use App\Events\StockUpdated;
use Illuminate\Support\Facades\Log;

class LogStockMovement
{
    public function handle(StockUpdated $event)
    {
        Log::info('Stock updated', [
            'product_id' => $event->product->id,
            'new_quantity' => $event->product->quantity,
            'movement_type' => $event->movement->type,
            'quantity' => $event->movement->quantity,
        ]);
    }
}