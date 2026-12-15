@extends('layouts.app')

@section('title', 'Delivery Zones & Fees - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-map-marked-alt" style="color:var(--emerald-bright);"></i> Tanzania Delivery Zones &amp; Fees</h1>
            <p style="color:var(--text-light);">Configure location-based shipping fees and estimated delivery timelines for Arusha and all Tanzanian regions</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
    </div>

    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-body">
            <h2 style="font-size:1.05rem; font-weight:700; margin-bottom:1rem; color:var(--emerald-bright);">Add Delivery Zone</h2>
            <form action="{{ route('admin.delivery-zones.store') }}" method="POST" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap:0.85rem;">
                @csrf
                <div>
                    <label class="form-label" style="font-size:0.82rem;">Zone Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Arusha - Njiro Express" class="form-control">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.82rem;">Region *</label>
                    <input type="text" name="region" required placeholder="e.g. Arusha, Dar es Salaam" class="form-control">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.82rem;">Cities / Suburbs Keywords</label>
                    <input type="text" name="cities" placeholder="njiro, sakina, usa river" class="form-control">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.82rem;">Delivery Fee (TShs) *</label>
                    <input type="number" step="1" min="0" name="fee" required value="0" class="form-control">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.82rem;">Min Days *</label>
                    <input type="number" min="1" max="30" name="estimated_days_min" required value="1" class="form-control">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.82rem;">Max Days *</label>
                    <input type="number" min="1" max="45" name="estimated_days_max" required value="2" class="form-control">
                </div>
                <div>
                    <label class="form-label" style="font-size:0.82rem;">Notes</label>
                    <input type="text" name="notes" placeholder="Optional dispatch note" class="form-control">
                </div>
                <div style="display:flex; align-items:flex-end;">
                    <button type="submit" class="btn-primary" style="width:100%; justify-content:center;">
                        <i class="fas fa-plus"></i> Add Zone
                    </button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .zone-row-form {
            display: grid;
            grid-template-columns: 2fr 1.1fr 0.9fr 0.8fr 0.8fr auto;
            gap: 0.5rem;
            align-items: center;
        }
        @media (max-width: 960px) {
            .zone-row-form {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Zone &amp; Keywords</th>
                        <th>Region</th>
                        <th>Fee (TShs)</th>
                        <th>ETA (Days)</th>
                        <th>Status</th>
                        <th>Update / Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($zones as $zone)
                        <tr>
                            <td colspan="6" style="padding:0.75rem 0.5rem;">
                                <form action="{{ route('admin.delivery-zones.update', $zone) }}" method="POST" class="zone-row-form">
                                    @csrf
                                    @method('PUT')
                                    <div style="display:grid; gap:0.35rem;">
                                        <input type="text" name="name" value="{{ $zone->name }}" required class="form-control" style="font-weight:600;">
                                        <input type="text" name="cities" value="{{ $zone->cities }}" placeholder="Comma-separated cities/suburbs" class="form-control" style="font-size:0.78rem;">
                                        <input type="text" name="notes" value="{{ $zone->notes }}" placeholder="Notes" class="form-control" style="font-size:0.76rem;">
                                    </div>
                                    <input type="text" name="region" value="{{ $zone->region }}" required class="form-control">
                                    <input type="number" step="1" min="0" name="fee" value="{{ (int) $zone->fee }}" required class="form-control">
                                    <div style="display:flex; gap:0.35rem;">
                                        <input type="number" min="1" max="30" name="estimated_days_min" value="{{ $zone->estimated_days_min }}" required class="form-control" title="Min days">
                                        <input type="number" min="1" max="45" name="estimated_days_max" value="{{ $zone->estimated_days_max }}" required class="form-control" title="Max days">
                                    </div>
                                    <div>
                                        <span style="display:inline-block; padding:0.2rem 0.6rem; border-radius:999px; font-size:0.76rem; font-weight:700; {{ $zone->is_active ? 'background:rgba(16,185,129,0.2); color:#6ee7b7;' : 'background:rgba(148,163,184,0.2); color:#cbd5e1;' }}">
                                            {{ $zone->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                                        <button type="submit" class="btn-primary" style="padding:0.4rem 0.7rem; font-size:0.78rem;">Save</button>
                                </form>
                                        <form action="{{ route('admin.delivery-zones.toggle', $zone) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn-secondary" style="padding:0.4rem 0.65rem; font-size:0.78rem;">
                                                {{ $zone->is_active ? 'Disable' : 'Enable' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.delivery-zones.destroy', $zone) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this delivery zone?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-secondary" style="padding:0.4rem 0.65rem; font-size:0.78rem; border-color:rgba(239,68,68,0.45); color:#fca5a5;">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--text-light); padding:2rem 0;">No delivery zones defined yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
