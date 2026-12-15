<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'old_status',
        'new_status',
        'changed_by',
        'notes',
        'changed_at',
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function changer()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }

    // Accessors
    public function getOldStatusLabelAttribute()
    {
        return $this->old_status ?: 'N/A';
    }

    public function getNewStatusLabelAttribute()
    {
        return $this->new_status ?: 'N/A';
    }

    public function getChangedByNameAttribute()
    {
        if (is_numeric($this->changed_by) && $this->changer) {
            return $this->changer->full_name ?: $this->changer->username;
        }
        return $this->changed_by ?: 'System';
    }

    public function getFormattedDateAttribute()
    {
        return $this->changed_at ? $this->changed_at->format('M j, Y g:i A') : 'N/A';
    }
}