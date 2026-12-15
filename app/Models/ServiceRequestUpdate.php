<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequestUpdate extends Model
{
    protected $fillable = [
        'service_request_id',
        'status',
        'notes',
        'updated_by',
    ];

    public function serviceRequest()
    {
        return $this->belongsTo(ServiceRequest::class);
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
