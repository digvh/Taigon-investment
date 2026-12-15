<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = [
        'key',
        'label',
        'enabled',
        'group',
        'description',
    ];

    protected $casts = [
        'enabled' => 'boolean',
    ];

    public static function isEnabled(string $key, bool $default = true): bool
    {
        $row = static::where('key', $key)->first();
        return $row ? (bool) $row->enabled : $default;
    }
}
