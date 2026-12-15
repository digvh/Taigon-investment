<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;

class DeliveryZoneController extends Controller
{
    public function index()
    {
        $zones = DeliveryZone::orderBy('fee')->orderBy('name')->get();
        return view('admin.delivery-zones.index', compact('zones'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'region' => 'required|string|max:80',
            'cities' => 'nullable|string|max:500',
            'fee' => 'required|numeric|min:0|max:5000000',
            'estimated_days_min' => 'required|integer|min:1|max:30',
            'estimated_days_max' => 'required|integer|gte:estimated_days_min|max:45',
            'notes' => 'nullable|string|max:255',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        DeliveryZone::create($validated);

        return back()->with('success', 'Delivery zone added.');
    }

    public function update(Request $request, DeliveryZone $deliveryZone)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'region' => 'required|string|max:80',
            'cities' => 'nullable|string|max:500',
            'fee' => 'required|numeric|min:0|max:5000000',
            'estimated_days_min' => 'required|integer|min:1|max:30',
            'estimated_days_max' => 'required|integer|gte:estimated_days_min|max:45',
            'notes' => 'nullable|string|max:255',
        ]);

        $deliveryZone->update($validated);

        return back()->with('success', "Delivery zone '{$deliveryZone->name}' updated.");
    }

    public function toggle(DeliveryZone $deliveryZone)
    {
        $deliveryZone->is_active = !$deliveryZone->is_active;
        $deliveryZone->save();

        return back()->with('success', 'Delivery zone status updated.');
    }

    public function destroy(DeliveryZone $deliveryZone)
    {
        if ($deliveryZone->orders()->exists()) {
            $deliveryZone->is_active = false;
            $deliveryZone->save();
            return back()->with('info', 'Zone has linked orders, so it was deactivated instead of deleted.');
        }

        $deliveryZone->delete();
        return back()->with('success', 'Delivery zone deleted.');
    }
}
