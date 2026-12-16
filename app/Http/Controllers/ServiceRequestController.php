<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceRequestController extends Controller
{
    public function create(Request $request)
    {
        $selectedCategory = $request->query('category');
        if ($selectedCategory && !array_key_exists($selectedCategory, ServiceRequest::CATEGORIES)) {
            $selectedCategory = null;
        }

        $categories = ServiceRequest::CATEGORIES;
        $user = Auth::user();

        return view('services.create', compact('categories', 'selectedCategory', 'user'));
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) {
            return redirect()->route('services.create')
                ->with('success', 'Thank you! Your service booking request has been received.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:120',
            'email' => 'required|email|max:120',
            'phone' => 'required|string|max:30',
            'location' => 'required|string|max:255',
            'service_category' => ['required', Rule::in(array_keys(ServiceRequest::CATEGORIES))],
            'device_type' => 'required|string|max:120',
            'device_brand' => 'nullable|string|max:100',
            'device_model' => 'nullable|string|max:120',
            'issue_description' => 'required|string|max:3000',
            'preferred_date' => 'nullable|date|after_or_equal:today',
            'preferred_time' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1500',
        ]);

        $categoryMeta = ServiceRequest::CATEGORIES[$validated['service_category']];

        $serviceRequest = DB::transaction(function () use ($validated, $categoryMeta) {
            $sr = ServiceRequest::create([
                'reference_number' => 'SRV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'access_token' => Str::random(32),
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'location' => $validated['location'],
                'service_category' => $validated['service_category'],
                'service_type' => $categoryMeta['service_type'],
                'device_type' => $validated['device_type'],
                'device_brand' => $validated['device_brand'] ?? null,
                'device_model' => $validated['device_model'] ?? null,
                'issue_description' => $validated['issue_description'],
                'preferred_date' => $validated['preferred_date'] ?? null,
                'preferred_time' => $validated['preferred_time'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            $sr->updates()->create([
                'status' => 'pending',
                'notes' => "Service booking submitted for {$categoryMeta['label']}.",
                'updated_by' => Auth::id(),
            ]);

            return $sr;
        });

        app(\App\Services\NotificationService::class)->sendServiceAppointment($serviceRequest);

        return redirect()->route('services.show', [
            'serviceRequest' => $serviceRequest->id,
            'token' => $serviceRequest->access_token,
        ])->with('success', "IT Service booking {$serviceRequest->reference_number} submitted successfully!");
    }

    public function lookup(Request $request)
    {
        $validated = $request->validate([
            'reference_number' => 'required|string|max:40',
            'email' => 'required|email|max:120',
        ]);

        $serviceRequest = ServiceRequest::where('reference_number', trim($validated['reference_number']))
            ->where('email', trim($validated['email']))
            ->first();

        if (!$serviceRequest) {
            return back()->with('error', 'No IT service booking matched that reference number and email.');
        }

        return redirect()->route('services.show', [
            'serviceRequest' => $serviceRequest->id,
            'token' => $serviceRequest->access_token,
        ]);
    }

    public function show(Request $request, ServiceRequest $serviceRequest)
    {
        $this->authorizeServiceRequest($request, $serviceRequest);
        $serviceRequest->load(['updates.updater', 'technician']);

        return view('services.show', compact('serviceRequest'));
    }

    public function customerIndex()
    {
        $serviceRequests = ServiceRequest::with('technician')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        return view('services.customer_index', compact('serviceRequests'));
    }

    protected function authorizeServiceRequest(Request $request, ServiceRequest $serviceRequest): void
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user && $user->isAdmin()) {
            return;
        }
        if ($user && $serviceRequest->user_id && (int) $serviceRequest->user_id === (int) $user->id) {
            return;
        }
        $token = (string) $request->query('token', '');
        if ($token !== '' && !empty($serviceRequest->access_token) && hash_equals((string) $serviceRequest->access_token, $token)) {
            return;
        }

        abort(403);
    }
}
