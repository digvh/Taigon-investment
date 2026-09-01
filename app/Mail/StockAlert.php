<?php

namespace App\Mail;

use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StockAlert extends Mailable
{
    use Queueable, SerializesModels;

    public Product $product;
    public int $currentQuantity;

    public function __construct(Product $product, int $currentQuantity)
    {
        $this->product = $product;
        $this->currentQuantity = $currentQuantity;
    }

    public function build()
    {
        return $this->subject('Low Stock Alert: ' . $this->product->name)
                    ->markdown('emails.stock-alert');
    }
}
