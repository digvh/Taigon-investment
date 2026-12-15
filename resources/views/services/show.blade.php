@extends('layouts.app')

@section('title', 'Service Booking ' . $serviceRequest->reference_number . ' - Taigon Investments')

@section('content')
<div style="padding: 1rem 0; max-width: 980px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.75rem; font-weight:800;">
                <i class="fas fa-tools" style="color:var(--emerald-bright);"></i> {{ $serviceRequest->reference_number }}
            </h1>
            <p style="color:var(--text-light);">
                {{ $serviceRequest->category_label }} &bull; Submitted {{ $serviceRequest->created_at->format('M d, Y H:i') }}
            </p>
        </div>
        <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
            <a href="{{ route('services.create') }}" class="btn-secondary">Book Another Service</a>
            @auth
                <a href="{{ route('customer.services.index') }}" class="btn-primary">My Bookings</a>
            @endauth
        </div>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.05rem; font-weight:700; color:var(--emerald-bright); margin-bottom:0.9rem;">Job &amp; Technician Status</h2>
                <div style="display:grid; gap:0.6rem; font-size:0.92rem;">
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-light);">Status</span>
                        <strong style="color:var(--emerald-bright);">{{ $serviceRequest->status_label }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-light);">Assigned Technician</span>
                        <strong>{{ $serviceRequest->assigned_technician_display }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-light);">Appointment</span>
                        <strong>
                            {{ $serviceRequest->preferred_date ? $serviceRequest->preferred_date->format('M d, Y') : 'To be confirmed' }}
                            @if($serviceRequest->preferred_time)
                                ({{ $serviceRequest->preferred_time }})
                            @endif
                        </strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-light);">Estimated Cost</span>
                        <strong>{{ $serviceRequest->estimated_cost !== null ? 'TShs ' . number_format($serviceRequest->estimated_cost, 0) : 'Pending assessment' }}</strong>
                    </div>
                    @if($serviceRequest->actual_cost !== null)
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-light);">Final / Actual Cost</span>
                            <strong>TShs {{ number_format($serviceRequest->actual_cost, 0) }}</strong>
                        </div>
                    @endif
                    @if($serviceRequest->technician_notes)
                        <div style="margin-top:0.5rem; padding:0.75rem; border-radius:0.65rem; background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.28);">
                            <strong style="font-size:0.82rem; color:var(--emerald-bright);">Technician Notes:</strong>
                            <div style="font-size:0.88rem; margin-top:0.25rem;">{{ $serviceRequest->technician_notes }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.05rem; font-weight:700; color:var(--emerald-bright); margin-bottom:0.9rem;">Device &amp; Customer Details</h2>
                <div style="display:grid; gap:0.55rem; font-size:0.92rem;">
                    <div><span style="color:var(--text-light);">Customer:</span> <strong>{{ $serviceRequest->customer_name }}</strong></div>
                    <div><span style="color:var(--text-light);">Phone / Email:</span> {{ $serviceRequest->phone }} &bull; {{ $serviceRequest->email }}</div>
                    <div><span style="color:var(--text-light);">Location:</span> {{ $serviceRequest->location }}</div>
                    <div>
                        <span style="color:var(--text-light);">Device / System:</span>
                        {{ $serviceRequest->device_type }}
                        @if($serviceRequest->device_brand || $serviceRequest->device_model)
                            ({{ trim($serviceRequest->device_brand . ' ' . $serviceRequest->device_model) }})
                        @endif
                    </div>
                    <div style="margin-top:0.4rem; padding-top:0.65rem; border-top:1px solid rgba(255,255,255,0.1);">
                        <strong style="font-size:0.84rem; color:var(--text-light);">Reported Issue / Scope:</strong>
                        <p style="margin-top:0.3rem; line-height:1.55;">{{ $serviceRequest->issue_description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h2 style="font-size:1.05rem; font-weight:700; color:var(--emerald-bright); margin-bottom:1rem;">
                <i class="fas fa-history"></i> Job Progress Timeline
            </h2>
            @forelse($serviceRequest->updates as $upd)
                <div style="padding:0.75rem 0; border-bottom:1px solid rgba(255,255,255,0.08); display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap;">
                    <div>
                        <strong style="color:#f8fafc;">{{ \App\Models\ServiceRequest::STATUSES[$upd->status] ?? ucfirst($upd->status) }}</strong>
                        @if($upd->notes)
                            <div style="font-size:0.88rem; color:var(--text-light); margin-top:0.2rem;">{{ $upd->notes }}</div>
                        @endif
                    </div>
                    <div style="font-size:0.8rem; color:var(--text-light);">
                        {{ $upd->created_at->format('M d, Y H:i') }}
                    </div>
                </div>
            @empty
                <p style="color:var(--text-light);">Booking received and awaiting review.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
