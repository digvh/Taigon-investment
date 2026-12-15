<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public const METHOD_MOBILE_MONEY = 'mobile_money';
    public const METHOD_BANK_TRANSFER = 'bank_transfer';
    public const METHOD_CARD = 'card';
    public const METHOD_COD = 'cash_on_delivery';

    public const METHODS = [
        self::METHOD_MOBILE_MONEY => 'Mobile Money (M-Pesa / Tigo Pesa / Airtel Money / Halopesa)',
        self::METHOD_BANK_TRANSFER => 'Bank Transfer (CRDB / NMB / Direct Deposit)',
        self::METHOD_CARD => 'Debit / Credit Card (Visa / Mastercard)',
        self::METHOD_COD => 'Cash on Delivery',
    ];

    public const MOBILE_CHANNELS = [
        'mpesa' => 'Vodacom M-Pesa',
        'tigopesa' => 'Tigo Pesa (Mixx by Yas)',
        'airtel_money' => 'Airtel Money',
        'halopesa' => 'Halopesa',
    ];

    public const STATUS_PENDING = 'pending';
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_PAID = 'paid';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_REFUND_PENDING = 'refund_pending';
    public const STATUS_REFUNDED = 'refunded';

    protected $fillable = [
        'order_id',
        'user_id',
        'transaction_reference',
        'provider',
        'channel',
        'provider_reference',
        'payer_phone',
        'amount',
        'currency',
        'status',
        'gateway_response',
        'failure_reason',
        'paid_at',
        'refunded_amount',
        'refund_status',
        'refund_reason',
        'refunded_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'gateway_response' => 'array',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function canRetry(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_FAILED, self::STATUS_CANCELLED], true);
    }

    public function getMethodLabelAttribute(): string
    {
        return self::METHODS[$this->provider] ?? ucwords(str_replace('_', ' ', (string) $this->provider));
    }

    public function getChannelLabelAttribute(): ?string
    {
        if (!$this->channel) {
            return null;
        }
        return self::MOBILE_CHANNELS[$this->channel] ?? ucwords(str_replace('_', ' ', $this->channel));
    }
}
