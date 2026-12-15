<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Quotation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_QUOTED = 'quoted';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_CONVERTED = 'converted';
    public const STATUS_EXPIRED = 'expired';

    public const ORGANIZATION_TYPES = [
        'school' => 'School',
        'university' => 'University / College',
        'hotel' => 'Hotel / Hospitality',
        'hospital' => 'Hospital / Clinic',
        'office' => 'Corporate Office',
        'government' => 'Government Institution',
        'isp' => 'Internet Service Provider (ISP)',
        'company' => 'Private Company / SME',
        'other' => 'Other Organization',
    ];

    protected $fillable = [
        'reference_number',
        'access_token',
        'user_id',
        'is_bulk_order',
        'organization_name',
        'organization_type',
        'contact_name',
        'email',
        'phone',
        'city',
        'region',
        'delivery_address',
        'special_requirements',
        'subtotal_amount',
        'discount_amount',
        'total_amount',
        'status',
        'valid_until',
        'terms_conditions',
        'admin_notes',
        'sent_at',
        'responded_at',
        'converted_order_id',
    ];

    protected $casts = [
        'is_bulk_order' => 'boolean',
        'subtotal_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'valid_until' => 'date',
        'sent_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $quotation) {
            if (empty($quotation->reference_number)) {
                $quotation->reference_number = 'RFQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));
            }
            if (empty($quotation->access_token)) {
                $quotation->access_token = Str::random(40);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function convertedOrder()
    {
        return $this->belongsTo(Order::class, 'converted_order_id');
    }

    public function getOrganizationTypeLabelAttribute(): string
    {
        return self::ORGANIZATION_TYPES[$this->organization_type] ?? ucfirst((string) $this->organization_type);
    }

    public function isExpired(): bool
    {
        return $this->valid_until !== null && $this->valid_until->lt(today());
    }

    public function canRespond(): bool
    {
        return $this->status === self::STATUS_QUOTED && !$this->isExpired();
    }

    public function canConvert(): bool
    {
        return $this->status === self::STATUS_ACCEPTED && $this->converted_order_id === null;
    }

    public function recalculateTotals(): void
    {
        $subtotal = (float) $this->items()->sum('line_total');
        $discount = min($subtotal, max(0.0, (float) $this->discount_amount));
        $this->update([
            'subtotal_amount' => round($subtotal, 2),
            'discount_amount' => round($discount, 2),
            'total_amount' => round(max(0.0, $subtotal - $discount), 2),
        ]);
    }
}
