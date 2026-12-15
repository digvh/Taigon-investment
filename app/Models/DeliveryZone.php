<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryZone extends Model
{
    protected $fillable = [
        'name',
        'region',
        'cities',
        'fee',
        'estimated_days_min',
        'estimated_days_max',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'fee' => 'decimal:2',
        'estimated_days_min' => 'integer',
        'estimated_days_max' => 'integer',
        'is_active' => 'boolean',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getEtaLabelAttribute(): string
    {
        if ($this->estimated_days_min === $this->estimated_days_max) {
            $d = $this->estimated_days_min;
            return $d . ' ' . ($d === 1 ? 'business day' : 'business days');
        }
        return "{$this->estimated_days_min}-{$this->estimated_days_max} business days";
    }

    public function estimatedDateFrom(?\Carbon\CarbonInterface $from = null): \Carbon\CarbonInterface
    {
        $base = $from ? \Illuminate\Support\Carbon::parse($from) : now();
        return $base->copy()->addWeekdays(max(1, (int) $this->estimated_days_max));
    }
}
