<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $fillable = [
        'dedup_key',
        'event_type',
        'channel',
        'recipient',
        'subject',
        'message',
        'status',
        'error_message',
        'notifiable_type',
        'notifiable_id',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];
}
