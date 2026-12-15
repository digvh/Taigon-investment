<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = ServiceRequest::with(['technician', 'user']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('service_category', $request->category);
        }

        $serviceRequests = $query->latest()->paginate(20);
        $counts = [
            'all' => ServiceRequest::count(),
            'pending' => ServiceRequest::where('status', 'pending')->count(),
            'scheduled' => ServiceRequest::where('status', 'scheduled')->count(),
            'in_progress' => ServiceRequest::where('status', 'in_progress')->count(),
            'completed' => ServiceRequest::where('status', 'completed')->count(),
        ];

        return view('admin.services.index', compact('serviceRequests', 'counts'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        $serviceRequest->load(['updates.updater', 'technician', 'user']);
        $technicians = User::whereIn('role', ['admin', 'courier'])
            ->where('is_active', true)
            ->orderBy('full_name')
            ->get();

        return view('admin.services.show', compact('serviceRequest', 'technicians'));
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(ServiceRequest::STATUSES))],
            'assigned_technician_id' => 'nullable|exists:users,id',
            'technician_name' => 'nullable|string|max:120',
            'estimated_cost' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'preferred_date' => 'nullable|date',
            'preferred_time' => 'nullable|string|max:50',
            'technician_notes' => 'nullable|string|max:2000',
            'progress_note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($serviceRequest, $validated) {
            $updateData = [
                'status' => $validated['status'],
                'assigned_technician_id' => $validated['assigned_technician_id'] ?? null,
                'technician_name' => $validated['technician_name'] ?? null,
                'estimated_cost' => $validated['estimated_cost'] ?? null,
                'actual_cost' => $validated['actual_cost'] ?? null,
                'preferred_date' => $validated['preferred_date'] ?? $serviceRequest->preferred_date,
                'preferred_time' => $validated['preferred_time'] ?? $serviceRequest->preferred_time,
                'technician_notes' => $validated['technician_notes'] ?? $serviceRequest->technician_notes,
            ];

            if ($validated['status'] === 'completed' && !$serviceRequest->completed_at) {
                $updateData['completed_at'] = now();
            }

            $serviceRequest->update($updateData);
            $serviceRequest->refresh();

            $statusLabel = ServiceRequest::STATUSES[$validated['status']] ?? ucfirst($validated['status']);
            $noteParts = ["Status set to {$statusLabel}"];
            if ($serviceRequest->assigned_technician_display !== 'Awaiting Assignment') {
                $noteParts[] = "Technician: {$serviceRequest->assigned_technician_display}";
            }
            if ($validated['estimated_cost'] !== null) {
                $noteParts[] = 'Estimate: TShs ' . number_format((float) $validated['estimated_cost'], 0);
            }
            if (!empty($validated['progress_note'])) {
                $noteParts[] = $validated['progress_note'];
            }

            $serviceRequest->updates()->create([
                'status' => $validated['status'],
                'notes' => implode(' — ', $noteParts),
                'updated_by' => Auth::id(),
            ]);
        });

        $freshSr = $serviceRequest->fresh('user');
        if ($freshSr) {
            $notif = app(\App\Services\NotificationService::class);
            if ($freshSr->status === 'completed') {
                $notif->sendServiceCompletion($freshSr);
            } elseif (in_array($freshSr->status, ['scheduled', 'in_progress'], true)) {
                $notif->sendServiceAppointment($freshSr);
            }
        }

        return back()->with('success', "Service booking {$serviceRequest->reference_number} updated.");
    }
}
