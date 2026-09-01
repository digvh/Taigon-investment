<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'price' => $this->price,
            'formatted_price' => 'TShs ' . number_format($this->price, 0),
            'category' => $this->category,
            'image_url' => $this->image_url,
            'brand' => $this->brand,
            'model' => $this->model,
            'stock' => $this->quantity,
            'in_stock' => $this->isInStock(),
            'description' => $this->when($this->description, $this->description),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
