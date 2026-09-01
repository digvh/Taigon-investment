<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public Collection $orderItems;
    public float $total;

    public function __construct(Order $order, Collection $orderItems, float $total)
    {
        $this->order = $order;
        $this->orderItems = $orderItems;
        $this->total = $total;
    }

    public function build()
    {
        return $this->subject('Order Confirmation #' . $this->order->tracking_id . ' - Taigon Investment')
                    ->view('emails.orders.confirmation');
    }
}
