<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_PENDING = 'Pending';
    public const STATUS_PROCESSING = 'Processing';
    public const STATUS_SHIPPED = 'Shipped';
    public const STATUS_DELIVERED = 'Delivered';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';

    protected $fillable = [
        'tracking_id',
        'user_id',
        'promotion_id',
        'coupon_code',
        'payment_method',
        'payment_status',
        'paid_at',
        'delivery_zone_id',
        'delivery_fee',
        'first_name',
        'last_name',
        'email',
        'phone',
        'city',
        'state',
        'address',
        'order_status',
        'order_date',
        'estimated_delivery_date',
        'delivered_at',
        'delivery_confirmed_at',
        'delivery_confirmed_by',
        'recipient_name',
        'proof_of_delivery_note',
        'proof_of_delivery_photo',
        'cancelled_at',
        'cancellation_reason',
        'subtotal_amount',
        'discount_amount',
        'total_amount',
        'courier_id',
        'notification_method',
        'notes',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'estimated_delivery_date' => 'date',
        'delivered_at' => 'datetime',
        'delivery_confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'paid_at' => 'datetime',
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================================
    // Boot
    // ============================================================

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $order) {
            if (empty($order->tracking_id)) {
                $order->tracking_id = $order->generateTrackingId();
            }
        });
    }

    // ============================================================
    // Helpers
    // ============================================================

    public function generateTrackingId(): string
    {
        return 'TGN-' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
    }

    // ============================================================
    // Relationships
    // ============================================================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function promotion()
    {
        return $this->belongsTo(Promotion::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function deliveryZone()
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    public function returns()
    {
        return $this->hasMany(OrderReturn::class)->latest();
    }

    // ============================================================
    // Scopes – all with proper Builder type hints
    // ============================================================

    public function scopePending(Builder $query): Builder
    {
        return $query->where('order_status', self::STATUS_PENDING);
    }

    public function scopeProcessing(Builder $query): Builder
    {
        return $query->where('order_status', self::STATUS_PROCESSING);
    }

    public function scopeShipped(Builder $query): Builder
    {
        return $query->where('order_status', self::STATUS_SHIPPED);
    }

    public function scopeDelivered(Builder $query): Builder
    {
        return $query->where('order_status', self::STATUS_DELIVERED);
    }

    public function scopeCompleted(Builder $query): Builder
    {
        return $query->where('order_status', self::STATUS_COMPLETED);
    }

    public function scopeCancelled(Builder $query): Builder
    {
        return $query->where('order_status', self::STATUS_CANCELLED);
    }

    public function scopeAssignedToCourier(Builder $query, int $courierId): Builder
    {
        return $query->where('courier_id', $courierId);
    }

    public function scopeByDateRange(Builder $query, string $start, string $end): Builder
    {
        return $query->whereBetween('order_date', [$start, $end]);
    }

    public function scopeByEmail(Builder $query, string $email): Builder
    {
        return $query->where('email', $email);
    }

    public function scopeByTrackingId(Builder $query, string $trackingId): Builder
    {
        return $query->where('tracking_id', $trackingId);
    }

    // ============================================================
    // Accessors
    // ============================================================

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->order_status ?? 'N/A';
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->order_status) {
            self::STATUS_PENDING   => 'warning',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_SHIPPED    => 'primary',
            self::STATUS_DELIVERED,
            self::STATUS_COMPLETED  => 'success',
            self::STATUS_CANCELLED  => 'danger',
            default                 => 'secondary',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return sprintf(
            '<span class="badge bg-%s">%s</span>',
            $this->status_color,
            e($this->status_label)
        );
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->items->sum('quantity');
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'TShs ' . number_format($this->total_amount, 0);
    }

    public function getProgressPercentageAttribute(): int
    {
        return match ($this->order_status) {
            self::STATUS_PENDING    => 25,
            self::STATUS_PROCESSING => 50,
            self::STATUS_SHIPPED    => 75,
            self::STATUS_DELIVERED,
            self::STATUS_COMPLETED  => 100,
            self::STATUS_CANCELLED  => 0,
            default                 => 0,
        };
    }

    // ============================================================
    // Status helpers
    // ============================================================

    public function isPending(): bool
    {
        return $this->order_status === self::STATUS_PENDING;
    }

    public function isProcessing(): bool
    {
        return $this->order_status === self::STATUS_PROCESSING;
    }

    public function isShipped(): bool
    {
        return $this->order_status === self::STATUS_SHIPPED;
    }

    public function isDelivered(): bool
    {
        return $this->order_status === self::STATUS_DELIVERED;
    }

    public function isCompleted(): bool
    {
        return $this->order_status === self::STATUS_COMPLETED;
    }

    public function isCancelled(): bool
    {
        return $this->order_status === self::STATUS_CANCELLED;
    }

    /**
     * Check if the order can transition to a new status.
     */
    public function canUpdateStatus(string $newStatus): bool
    {
        $validTransitions = [
            self::STATUS_PENDING   => [self::STATUS_PROCESSING, self::STATUS_CANCELLED],
            self::STATUS_PROCESSING => [self::STATUS_SHIPPED, self::STATUS_CANCELLED],
            self::STATUS_SHIPPED   => [self::STATUS_DELIVERED, self::STATUS_CANCELLED],
            self::STATUS_DELIVERED => [self::STATUS_COMPLETED],
            self::STATUS_COMPLETED => [],
            self::STATUS_CANCELLED => [],
        ];

        return in_array($newStatus, $validTransitions[$this->order_status] ?? [], true);
    }

    /**
     * Update the order status with history logging.
     */
    public function updateStatus(string $newStatus, ?string $notes = null): bool
    {
        if (!$this->canUpdateStatus($newStatus)) {
            return false;
        }

        $oldStatus = $this->order_status;
        $this->order_status = $newStatus;
        $this->save();

        $this->statusHistories()->create([
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes'      => $notes,
        ]);

        return true;
    }

    public function hasCourier(): bool
    {
        return !empty($this->courier_id);
    }

    public function hasUser(): bool
    {
        return !empty($this->user_id);
    }

    public function hasProofOfDelivery(): bool
    {
        return !empty($this->proof_of_delivery_photo) || !empty($this->proof_of_delivery_note) || !empty($this->recipient_name);
    }

    public function isDeliveryConfirmed(): bool
    {
        return !empty($this->delivery_confirmed_at);
    }

    public function canBeCancelledByCustomer(): bool
    {
        return $this->order_status === self::STATUS_PENDING;
    }

    public function canRequestReturn(): bool
    {
        return in_array($this->order_status, [self::STATUS_DELIVERED, self::STATUS_COMPLETED], true);
    }
}