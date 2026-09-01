<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderStatusUpdate extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;
    public string $oldStatus;
    public string $newStatus;
    public ?string $notes;

    public function __construct(Order $order, string $oldStatus, string $newStatus, ?string $notes = null)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
        $this->notes = $notes;
    }

    public function build()
    {
        return $this->subject('Order Status Update #' . $this->order->tracking_id . ' - Taigon Investment')
                    ->view('emails.orders.status-update');
    }
}
