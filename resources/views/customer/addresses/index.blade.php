@extends('layouts.app')

@section('title', 'Saved Delivery Addresses - Taigon Investments')

@section('content')
<div class="addresses-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.75rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-map-marker-alt" style="color:var(--emerald-bright);"></i> Saved Delivery Addresses</h1>
            <p style="color:var(--text-light);">Manage delivery addresses for faster checkout across Arusha and Tanzania</p>
        </div>
        <a href="{{ route('customer.dashboard') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <style>
        @media (max-width: 820px) {
            .addr-grid { grid-template-columns: 1fr !important; }
        }
        @media (max-width: 480px) {
            .addr-row { grid-template-columns: 1fr !important; }
        }
    </style>

    <div style="display:grid; grid-template-columns:1fr 1.2fr; gap:1.75rem; align-items:start;" class="addr-grid">
        <div class="glass-panel" style="padding:1.5rem;">
            <h2 style="font-size:1.15rem; margin-bottom:1rem; color:var(--emerald-bright);">Add New Address</h2>
            <form action="{{ route('customer.addresses.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Label *</label>
                    <input type="text" name="label" value="{{ old('label', 'Office') }}" placeholder="Home, Office, School..." required>
                </div>
                <div class="form-group">
                    <label>Recipient Name *</label>
                    <input type="text" name="recipient_name" value="{{ old('recipient_name', Auth::user()->full_name ?: Auth::user()->username) }}" placeholder="e.g. Amina Hassan" required>
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="e.g. +255 740 610 143" required>
                </div>
                <div class="addr-row" style="display:grid; grid-template-columns:1fr 1fr; gap:0.75rem;">
                    <div class="form-group">
                        <label>City *</label>
                        <input type="text" name="city" value="{{ old('city', 'Arusha') }}" placeholder="e.g. Arusha" required>
                    </div>
                    <div class="form-group">
                        <label>Region *</label>
                        <input type="text" name="region" value="{{ old('region', 'Arusha') }}" placeholder="e.g. Arusha" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Street / Landmark / Address *</label>
                    <textarea name="address_line" rows="2" placeholder="Street, building, floor, or nearby landmark..." required>{{ old('address_line', Auth::user()->address) }}</textarea>
                </div>
                <label style="display:inline-flex; align-items:center; gap:0.5rem; margin-bottom:1rem; cursor:pointer; font-size:0.88rem;">
                    <input type="checkbox" name="is_default" value="1" style="width:auto;">
                    Set as default delivery address
                </label>
                <button type="submit" class="btn-primary" style="width:100%;">
                    <i class="fas fa-save"></i> Save Address
                </button>
            </form>
        </div>

        <div style="display:grid; gap:1rem;">
            @forelse($addresses as $address)
                <div class="glass-panel" style="padding:1.35rem; display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; align-items:flex-start;">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.35rem;">
                            <strong style="font-size:1.05rem;">{{ $address->label }}</strong>
                            @if($address->is_default)
                                <span style="padding:0.15rem 0.6rem; border-radius:999px; font-size:0.72rem; font-weight:700; background:rgba(16,185,129,0.22); color:var(--emerald-bright);">
                                    Default
                                </span>
                            @endif
                        </div>
                        <div style="color:var(--text-mid); font-weight:600;">{{ $address->recipient_name }} &bull; {{ $address->phone }}</div>
                        <div style="color:var(--text-light); font-size:0.9rem; margin-top:0.2rem;">
                            {{ $address->address_line }}, {{ $address->city }}, {{ $address->region }}
                        </div>
                    </div>
                    <div style="display:flex; gap:0.5rem; align-items:center;">
                        @if(!$address->is_default)
                            <form action="{{ route('customer.addresses.default', $address) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn-secondary" style="padding:0.45rem 0.85rem; font-size:0.78rem;">
                                    Make Default
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('customer.addresses.destroy', $address) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" style="padding:0.45rem 0.85rem; font-size:0.78rem;" onclick="return confirm('Delete this address?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="glass-panel" style="padding:2rem; text-align:center; color:var(--text-light);">
                    No saved delivery addresses yet. Add one on the left for faster checkout.
                </div>
            @endforelse
        </div>
    </div>
</div>

<style>
    @media (max-width: 860px) {
        .addr-grid { grid-template-columns: 1fr !important; }
    }
</style>
@endsection
