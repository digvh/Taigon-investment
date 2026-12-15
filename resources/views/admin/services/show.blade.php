@extends('layouts.app')

@section('title', 'Manage Service ' . ($serviceRequest->reference_number ?? $serviceRequest->id) . ' - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0; max-width: 1020px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.75rem; font-weight:800;"><i class="fas fa-tools" style="color:var(--emerald-bright);"></i> {{ $serviceRequest->reference_number ?? ('SRV-' . $serviceRequest->id) }}</h1>
            <p style="color:var(--text-light);">{{ $serviceRequest->category_label }} &bull; {{ $serviceRequest->customer_name }}</p>
        </div>
        <a href="{{ route('admin.services.index') }}" class="btn-secondary">Back to Bookings</a>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.05rem; font-weight:700; color:var(--emerald-bright); margin-bottom:0.9rem;">Customer &amp; Hardware Brief</h2>
                <div style="display:grid; gap:0.55rem; font-size:0.92rem;">
                    <div><strong>Customer:</strong> {{ $serviceRequest->customer_name }}</div>
                    <div><strong>Contact:</strong> {{ $serviceRequest->phone }} &bull; {{ $serviceRequest->email }}</div>
                    <div><strong>Location:</strong> {{ $serviceRequest->location }}</div>
                    <div><strong>Device:</strong> {{ $serviceRequest->device_type }} {{ $serviceRequest->device_brand }} {{ $serviceRequest->device_model }}</div>
                    <div><strong>Preferred Slot:</strong> {{ $serviceRequest->preferred_date ? $serviceRequest->preferred_date->format('M d, Y') : 'Flexible' }} {{ $serviceRequest->preferred_time }}</div>
                    <div style="margin-top:0.5rem; padding:0.75rem; border-radius:0.65rem; background:rgba(255,255,255,0.04);">
                        <strong>Issue Description:</strong>
                        <p style="margin-top:0.25rem; color:var(--text-light);">{{ $serviceRequest->issue_description }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.05rem; font-weight:700; color:var(--emerald-bright); margin-bottom:0.9rem;">Assign Technician &amp; Update Progress</h2>
                <form action="{{ route('admin.services.update', $serviceRequest) }}" method="POST" style="display:grid; gap:0.85rem;">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="form-label" style="font-size:0.82rem;">Job Status *</label>
                        <select name="status" required class="form-control">
                            @foreach(\App\Models\ServiceRequest::STATUSES as $stKey => $stLabel)
                                <option value="{{ $stKey }}" {{ $serviceRequest->status === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr)); gap:0.65rem;">
                        <div>
                            <label class="form-label" style="font-size:0.82rem;">Assign Staff User</label>
                            <select name="assigned_technician_id" class="form-control">
                                <option value="">-- Optional --</option>
                                @foreach($technicians as $tech)
                                    <option value="{{ $tech->id }}" {{ (int) $serviceRequest->assigned_technician_id === (int) $tech->id ? 'selected' : '' }}>
                                        {{ $tech->full_name ?: $tech->username }} ({{ ucfirst($tech->role) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label" style="font-size:0.82rem;">Technician Name</label>
                            <input type="text" name="technician_name" value="{{ old('technician_name', $serviceRequest->technician_name) }}" placeholder="e.g. Eng. Baraka" class="form-control">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr)); gap:0.65rem;">
                        <div>
                            <label class="form-label" style="font-size:0.82rem;">Estimated Cost (TShs)</label>
                            <input type="number" step="0.01" min="0" name="estimated_cost" value="{{ old('estimated_cost', $serviceRequest->estimated_cost) }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" style="font-size:0.82rem;">Actual Cost (TShs)</label>
                            <input type="number" step="0.01" min="0" name="actual_cost" value="{{ old('actual_cost', $serviceRequest->actual_cost) }}" class="form-control">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr)); gap:0.65rem;">
                        <div>
                            <label class="form-label" style="font-size:0.82rem;">Scheduled Date</label>
                            <input type="date" name="preferred_date" value="{{ $serviceRequest->preferred_date ? $serviceRequest->preferred_date->format('Y-m-d') : '' }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" style="font-size:0.82rem;">Time Window</label>
                            <input type="text" name="preferred_time" value="{{ old('preferred_time', $serviceRequest->preferred_time) }}" class="form-control">
                        </div>
                    </div>

                    <div>
                        <label class="form-label" style="font-size:0.82rem;">Customer-Visible Diagnostic / Technician Notes</label>
                        <textarea name="technician_notes" rows="2" class="form-control">{{ old('technician_notes', $serviceRequest->technician_notes) }}</textarea>
                    </div>

                    <div>
                        <label class="form-label" style="font-size:0.82rem;">Timeline Progress Note</label>
                        <input type="text" name="progress_note" placeholder="e.g. Ordered replacement SSD, ready tomorrow" class="form-control">
                    </div>

                    <button type="submit" class="btn-primary" style="justify-content:center;">Save Service Update</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
