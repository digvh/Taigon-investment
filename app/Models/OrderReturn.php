<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReturn extends Model
{
    public const STATUS_REQUESTED = 'requested';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_ITEMS_RECEIVED = 'items_received';
    public const STATUS_REFUNDED = 'refunded';

    public const STATUSES = [
        self::STATUS_REQUESTED => 'Requested',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_REJECTED => 'Rejected',
        self::STATUS_ITEMS_RECEIVED => 'Items Received',
        self::STATUS_REFUNDED => 'Refunded',
    ];

    protected $fillable = [
        'return_number',
        'order_id',
        'user_id',
        'status',
        'resolution_type',
        'reason',
        'customer_notes',
        'requested_amount',
        'approved_refund_amount',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
        'completed_at',
    ];

    protected $casts = [
        'requested_amount' => 'decimal:2',
        'approved_refund_amount' => 'decimal:2',
        'reviewed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isOpen(): bool
    {
        return in_array($this->status, [
            self::STATUS_REQUESTED,
            self::STATUS_APPROVED,
            self::STATUS_ITEMS_RECEIVED,
        ], true);
    }
}
