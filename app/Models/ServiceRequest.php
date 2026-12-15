<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    public const CATEGORIES = [
        'laptop_desktop_repair' => [
            'label' => 'Laptop & Desktop Repairs',
            'service_type' => 'repair',
            'icon' => 'fa-laptop-medical',
            'summary' => 'Diagnostics, screen/keyboard replacement, board repair, OS & SSD upgrades.',
        ],
        'cctv_installation' => [
            'label' => 'CCTV Installation',
            'service_type' => 'installation',
            'icon' => 'fa-video',
            'summary' => 'Hikvision/Dahua HD & IP camera mounting, NVR setup, remote mobile viewing.',
        ],
        'network_installation' => [
            'label' => 'Network Installation',
            'service_type' => 'installation',
            'icon' => 'fa-network-wired',
            'summary' => 'Structured Cat6 cabling, office switches, UniFi Wi-Fi access points & racks.',
        ],
        'router_configuration' => [
            'label' => 'Router Configuration',
            'service_type' => 'installation',
            'icon' => 'fa-wifi',
            'summary' => 'MikroTik, Cisco, and enterprise router firewall, VLAN, VPN & failover setup.',
        ],
        'printer_repair' => [
            'label' => 'Printer Repair',
            'service_type' => 'repair',
            'icon' => 'fa-print',
            'summary' => 'HP, Canon, Ricoh fuser, pickup roller, PSU, and paper-jam servicing.',
        ],
        'hardware_maintenance' => [
            'label' => 'Hardware Maintenance',
            'service_type' => 'maintenance',
            'icon' => 'fa-tools',
            'summary' => 'Preventive cleaning, thermal repasting, server health checks & SLA upkeep.',
        ],
        'it_consultation' => [
            'label' => 'IT Consultations',
            'service_type' => 'consultation',
            'icon' => 'fa-chalkboard-teacher',
            'summary' => 'Site surveys, hardware sizing, network architecture, and procurement planning.',
        ],
    ];

    public const STATUSES = [
        'pending' => 'Pending Review',
        'scheduled' => 'Scheduled',
        'in_progress' => 'In Progress',
        'completed' => 'Completed',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'reference_number',
        'access_token',
        'user_id',
        'customer_name',
        'email',
        'phone',
        'location',
        'device_type',
        'device_brand',
        'device_model',
        'issue_description',
        'service_type',
        'service_category',
        'preferred_date',
        'preferred_time',
        'status',
        'assigned_technician_id',
        'technician_name',
        'estimated_cost',
        'actual_cost',
        'notes',
        'technician_notes',
        'completed_at',
    ];

    protected $casts = [
        'preferred_date' => 'date',
        'estimated_cost' => 'decimal:2',
        'actual_cost' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'assigned_technician_id');
    }

    public function updates()
    {
        return $this->hasMany(ServiceRequestUpdate::class)->latest();
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->service_category]['label']
            ?? ucwords(str_replace('_', ' ', (string) $this->service_category));
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function getAssignedTechnicianDisplayAttribute(): string
    {
        if ($this->technician) {
            return $this->technician->full_name ?: $this->technician->username;
        }
        return $this->technician_name ?: 'Awaiting Assignment';
    }
}
