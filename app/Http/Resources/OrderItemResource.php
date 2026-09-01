<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'product_id' => $this->product_id,
            'product_name' => $this->product->name ?? 'Product #' . $this->product_id,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'formatted_price' => 'TShs ' . number_format($this->price, 0),
            'subtotal' => $this->quantity * $this->price,
            'formatted_subtotal' => 'TShs ' . number_format($this->quantity * $this->price, 0),
        ];
    }
}
