<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tracking_id' => $this->tracking_id,
            'status' => $this->order_status,
            'status_label' => $this->status_label,
            'total' => $this->total_amount,
            'formatted_total' => 'TShs ' . number_format($this->total_amount, 0),
            'items_count' => $this->items->count(),
            'order_date' => $this->created_at?->toISOString(),
            'items' => OrderItemResource::collection($this->whenLoaded('items')),
            'customer' => new UserResource($this->whenLoaded('user')),
            'courier' => new UserResource($this->whenLoaded('courier')),
        ];
    }
}
