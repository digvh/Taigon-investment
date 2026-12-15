<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public string $heading;
    public string $bodyText;
    public ?string $actionUrl;
    public ?string $actionLabel;
    public array $details;

    public function __construct(
        string $subjectLine,
        string $heading,
        string $bodyText,
        ?string $actionUrl = null,
        ?string $actionLabel = null,
        array $details = []
    ) {
        $this->subject($subjectLine);
        $this->heading = $heading;
        $this->bodyText = $bodyText;
        $this->actionUrl = $actionUrl;
        $this->actionLabel = $actionLabel;
        $this->details = $details;
    }

    public function build()
    {
        return $this->view('emails.customer-notification');
    }
}
