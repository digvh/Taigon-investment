<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductSpecification extends Model
{
    protected $fillable = [
        'product_id',
        'spec_key',
        'spec_label',
        'spec_value',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Category-specific technical specification templates.
     */
    public static function templatesForCategory(?string $category): array
    {
        $cat = strtolower((string) $category);

        if (str_contains($cat, 'laptop') || str_contains($cat, 'desktop') || str_contains($cat, 'server')) {
            return [
                'processor' => 'Processor',
                'generation' => 'Generation',
                'ram' => 'RAM',
                'ssd' => 'SSD Storage',
                'hdd' => 'HDD Storage',
                'gpu' => 'Graphics (GPU)',
                'screen_size' => 'Screen Size',
                'operating_system' => 'Operating System',
                'battery' => 'Battery',
            ];
        }

        if (str_contains($cat, 'network')) {
            return [
                'wifi_standard' => 'Wi-Fi Standard',
                'frequency' => 'Frequency Band',
                'ports' => 'Ports',
                'throughput' => 'Throughput',
                'coverage' => 'Coverage Area',
                'supported_features' => 'Supported Features',
            ];
        }

        if (str_contains($cat, 'cctv') || str_contains($cat, 'camera')) {
            return [
                'resolution' => 'Resolution',
                'camera_type' => 'Camera Type',
                'night_vision' => 'Night Vision',
                'storage' => 'Storage Support',
                'connectivity' => 'Connectivity',
                'weather_resistance' => 'Weather Resistance',
            ];
        }

        if (str_contains($cat, 'printer') || str_contains($cat, 'scanner')) {
            return [
                'printing_technology' => 'Printing Technology',
                'print_speed' => 'Print Speed',
                'resolution' => 'Print Resolution',
                'connectivity' => 'Connectivity',
                'paper_sizes' => 'Supported Paper Sizes',
            ];
        }

        return [
            'interface' => 'Interface / Ports',
            'capacity' => 'Capacity / Output',
            'compatibility' => 'Compatibility',
            'dimensions' => 'Dimensions / Form Factor',
        ];
    }

    /**
     * All grouped spec templates for dynamic admin UI switching.
     */
    public static function allTemplates(): array
    {
        return [
            'laptops' => self::templatesForCategory('laptop'),
            'networking' => self::templatesForCategory('network'),
            'cctv' => self::templatesForCategory('cctv'),
            'printers' => self::templatesForCategory('printer'),
            'default' => self::templatesForCategory('accessories'),
        ];
    }
}
