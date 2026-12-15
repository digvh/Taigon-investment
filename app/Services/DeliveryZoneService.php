<?php

namespace App\Services;

use App\Models\DeliveryZone;
use Illuminate\Support\Str;

class DeliveryZoneService
{
    public function resolveZone(?int $deliveryZoneId, ?string $city, ?string $region): ?DeliveryZone
    {
        if ($deliveryZoneId) {
            return DeliveryZone::active()->findOrFail($deliveryZoneId);
        }

        $activeZones = DeliveryZone::active()->orderBy('fee')->get();
        if ($activeZones->isEmpty()) {
            return null;
        }

        $cityNeedle = Str::lower(trim((string) $city));
        $regionNeedle = Str::lower(trim((string) $region));

        // First match by city keyword list (prioritise higher-specificity city matches first, e.g. njiro before arusha)
        foreach ($activeZones->sortByDesc(fn ($z) => strlen((string) $z->cities)) as $zone) {
            $keywords = array_filter(array_map(
                fn ($v) => Str::lower(trim($v)),
                explode(',', (string) $zone->cities)
            ));
            if ($cityNeedle !== '' && in_array($cityNeedle, $keywords, true)) {
                return $zone;
            }
        }

        // Next match by region name
        if ($regionNeedle !== '') {
            foreach ($activeZones as $zone) {
                $zoneRegion = Str::lower(trim((string) $zone->region));
                if ($zoneRegion === $regionNeedle || Str::contains($zoneRegion, $regionNeedle) || Str::contains($regionNeedle, $zoneRegion)) {
                    return $zone;
                }
            }
        }

        // Fallback to Other Regions zone if present
        return $activeZones->first(fn ($z) => Str::contains(Str::lower($z->region), 'other'))
            ?? $activeZones->first();
    }
}
