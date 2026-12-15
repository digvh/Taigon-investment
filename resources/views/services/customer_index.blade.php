@extends('layouts.app')

@section('title', 'My Service Bookings - Taigon Investments')

@section('content')
<div style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-tools" style="color:var(--emerald-bright);"></i> My IT Service Bookings</h1>
            <p style="color:var(--text-light);">Track repair diagnostics, installations, estimates, and technician assignments</p>
        </div>
        <a href="{{ route('services.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Book IT Service
        </a>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ref #</th>
                        <th>Service &amp; Device</th>
                        <th>Appointment</th>
                        <th>Technician</th>
                        <th>Estimate</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceRequests as $sr)
                        <tr>
                            <td><strong>{{ $sr->reference_number ?? ('SRV-' . $sr->id) }}</strong></td>
                            <td>
                                <strong>{{ $sr->category_label }}</strong>
                                <div style="font-size:0.78rem; color:var(--text-light);">{{ $sr->device_type }}</div>
                            </td>
                            <td style="font-size:0.85rem;">
                                {{ $sr->preferred_date ? $sr->preferred_date->format('M d, Y') : 'Pending' }}
                            </td>
                            <td>{{ $sr->assigned_technician_display }}</td>
                            <td>{{ $sr->estimated_cost !== null ? 'TShs ' . number_format($sr->estimated_cost, 0) : '—' }}</td>
                            <td><span style="color:var(--emerald-bright); font-weight:700;">{{ $sr->status_label }}</span></td>
                            <td>
                                <a href="{{ route('services.show', ['serviceRequest' => $sr->id, 'token' => $sr->access_token]) }}" class="btn-secondary" style="padding:0.4rem 0.8rem; font-size:0.8rem;">
                                    Track
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--text-light); padding:2.5rem 0;">
                                No IT service bookings yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:1.25rem;">
                {{ $serviceRequests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
