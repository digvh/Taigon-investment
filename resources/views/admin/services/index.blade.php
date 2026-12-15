@extends('layouts.app')

@section('title', 'IT Service Bookings - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-tools" style="color:var(--emerald-bright);"></i> IT Services &amp; Repair Jobs</h1>
            <p style="color:var(--text-light);">Assign technicians, set diagnostic/installation estimates, and update customer job status</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom:1.25rem;">
        <div style="display:flex; gap:0.45rem; flex-wrap:wrap;">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'scheduled' => 'Scheduled', 'in_progress' => 'In Progress', 'completed' => 'Completed'] as $st => $lbl)
                <a href="{{ route('admin.services.index', array_merge(request()->except('page'), ['status' => $st])) }}"
                   class="nav-link {{ request('status', 'all') === $st ? 'active' : '' }}"
                   style="border:1px solid rgba(255,255,255,0.12);">
                    {{ $lbl }} ({{ $counts[$st] ?? 0 }})
                </a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('admin.services.index') }}">
            <input type="hidden" name="status" value="{{ request('status', 'all') }}">
            <select name="category" class="form-control" onchange="this.form.submit()" style="min-width:210px;">
                <option value="all">All Service Categories</option>
                @foreach(\App\Models\ServiceRequest::CATEGORIES as $catKey => $catMeta)
                    <option value="{{ $catKey }}" {{ request('category') === $catKey ? 'selected' : '' }}>{{ $catMeta['label'] }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ref #</th>
                        <th>Customer &amp; Location</th>
                        <th>Service &amp; Device</th>
                        <th>Technician</th>
                        <th>Estimate</th>
                        <th>Status</th>
                        <th>Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($serviceRequests as $sr)
                        <tr>
                            <td>
                                <strong>{{ $sr->reference_number ?? ('SRV-' . $sr->id) }}</strong>
                                <div style="font-size:0.75rem; color:var(--text-light);">{{ $sr->created_at->format('M d, Y') }}</div>
                            </td>
                            <td>
                                <strong>{{ $sr->customer_name }}</strong>
                                <div style="font-size:0.76rem; color:var(--text-light);">{{ $sr->phone }} &bull; {{ $sr->location }}</div>
                            </td>
                            <td>
                                <strong>{{ $sr->category_label }}</strong>
                                <div style="font-size:0.76rem; color:var(--text-light);">{{ $sr->device_type }} {{ $sr->device_brand }}</div>
                            </td>
                            <td>{{ $sr->assigned_technician_display }}</td>
                            <td>{{ $sr->estimated_cost !== null ? 'TShs ' . number_format($sr->estimated_cost, 0) : 'Pending' }}</td>
                            <td><strong style="color:var(--emerald-bright);">{{ $sr->status_label }}</strong></td>
                            <td>
                                <a href="{{ route('admin.services.show', $sr) }}" class="btn-primary" style="padding:0.4rem 0.85rem; font-size:0.78rem;">
                                    Manage Job
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--text-light); padding:2rem 0;">No service requests match your filter.</td>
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
