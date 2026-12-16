@extends('layouts.app')

@section('title', 'IT Services Booking - Taigon Investments')
@section('meta_description', 'Book laptop repair, CCTV installation, network setup, router configuration, printer repair, hardware maintenance, and IT consultation in Arusha & Tanzania.')

@section('content')
<div style="padding: 1rem 0;">
    <div class="tg-reveal" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:2rem;">
        <div>
            <h1 style="font-size:2rem; font-weight:800;"><i class="fas fa-tools" style="color:var(--emerald-bright);"></i> IT Services &amp; Technical Support</h1>
            <p style="color:var(--text-light); max-width:680px;">Certified workshop diagnostics and on-site installations across Arusha and Tanzania. Select a service below, describe your hardware or project, and pick your preferred appointment.</p>
        </div>
        @auth
            <a href="{{ route('customer.services.index') }}" class="btn-secondary">
                <i class="fas fa-clipboard-list"></i> My Service Bookings
            </a>
        @endauth
    </div>

    <!-- 7 Core Service Categories -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap:1rem; margin-bottom:2rem;">
        @foreach($categories as $key => $meta)
            <button type="button"
                    onclick="selectServiceCategory('{{ $key }}', '{{ addslashes($meta['label']) }}')"
                    class="card service-pick-card"
                    data-cat="{{ $key }}"
                    style="text-align:left; padding:1.1rem; cursor:pointer; border:1.5px solid {{ ($selectedCategory ?? old('service_category', 'laptop_desktop_repair')) === $key ? 'var(--emerald-bright)' : 'rgba(255,255,255,0.12)' }}; background:rgba(15,23,42,0.55); transition:all 0.2s ease;">
                <div style="display:flex; align-items:center; gap:0.75rem; margin-bottom:0.5rem;">
                    <span style="width:38px; height:38px; border-radius:10px; background:rgba(16,185,129,0.18); color:var(--emerald-bright); display:inline-flex; align-items:center; justify-content:center;">
                        <i class="fas {{ $meta['icon'] }}"></i>
                    </span>
                    <strong style="color:#f8fafc; font-size:0.96rem;">{{ $meta['label'] }}</strong>
                </div>
                <p style="font-size:0.8rem; color:var(--text-light); line-height:1.45; margin:0;">{{ $meta['summary'] }}</p>
            </button>
        @endforeach
    </div>

    <style>
        .services-booking-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(260px, 1fr);
            gap: 1.5rem;
            align-items: start;
        }
        @media (max-width: 900px) {
            .services-booking-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="services-booking-grid">
        <!-- Booking Form -->
        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.25rem; font-weight:700; margin-bottom:1.25rem; color:var(--emerald-bright);">
                    <i class="fas fa-calendar-plus"></i> Schedule an Appointment
                </h2>
                <form action="{{ route('services.store') }}" method="POST" style="display:grid; gap:1rem;">
                    @csrf
                    <div style="position:absolute; left:-9999px; opacity:0; height:0; overflow:hidden;" aria-hidden="true">
                        <input type="text" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div>
                        <label class="form-label" for="service_category">Service Type *</label>
                        <select name="service_category" id="service_category" required class="form-control">
                            @foreach($categories as $key => $meta)
                                <option value="{{ $key }}" {{ old('service_category', $selectedCategory ?? 'laptop_desktop_repair') === $key ? 'selected' : '' }}>
                                    {{ $meta['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('service_category') <span style="color:#fca5a5; font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap:1rem;">
                        <div>
                            <label class="form-label" for="customer_name">Full Name / Organization *</label>
                            <input type="text" name="customer_name" id="customer_name" required value="{{ old('customer_name', $user->full_name ?? $user->username ?? '') }}" placeholder="e.g. Amina Hassan / Meru Hotel" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="email">Email Address *</label>
                            <input type="email" name="email" id="email" required value="{{ old('email', $user->email ?? '') }}" placeholder="e.g. amina@example.com" class="form-control">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap:1rem;">
                        <div>
                            <label class="form-label" for="phone">Phone / WhatsApp Number *</label>
                            <input type="text" name="phone" id="phone" required value="{{ old('phone', $user->phone ?? '') }}" placeholder="+255 7XX XXX XXX" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="location">Location / Site Address *</label>
                            <input type="text" name="location" id="location" required value="{{ old('location', $user->address ?? '') }}" placeholder="e.g. Njiro, Arusha / Drop-off at Clock Tower" class="form-control">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:1rem;">
                        <div>
                            <label class="form-label" for="device_type">Device / System Type *</label>
                            <input type="text" name="device_type" id="device_type" required value="{{ old('device_type') }}" placeholder="e.g. Laptop, 8-Cam CCTV, LaserJet" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="device_brand">Brand</label>
                            <input type="text" name="device_brand" id="device_brand" value="{{ old('device_brand') }}" placeholder="e.g. HP, Hikvision, Ubiquiti" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="device_model">Model / Serial</label>
                            <input type="text" name="device_model" id="device_model" value="{{ old('device_model') }}" placeholder="e.g. EliteBook 840 G8" class="form-control">
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap:1rem;">
                        <div>
                            <label class="form-label" for="preferred_date">Preferred Appointment Date</label>
                            <input type="date" name="preferred_date" id="preferred_date" min="{{ date('Y-m-d') }}" value="{{ old('preferred_date') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label" for="preferred_time">Preferred Time Window</label>
                            <select name="preferred_time" id="preferred_time" class="form-control">
                                <option value="">Flexible (09:00 - 17:00)</option>
                                <option value="Morning (09:00 - 12:00)" {{ old('preferred_time') === 'Morning (09:00 - 12:00)' ? 'selected' : '' }}>Morning (09:00 - 12:00)</option>
                                <option value="Afternoon (12:00 - 15:00)" {{ old('preferred_time') === 'Afternoon (12:00 - 15:00)' ? 'selected' : '' }}>Afternoon (12:00 - 15:00)</option>
                                <option value="Late Afternoon (15:00 - 17:30)" {{ old('preferred_time') === 'Late Afternoon (15:00 - 17:30)' ? 'selected' : '' }}>Late Afternoon (15:00 - 17:30)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="issue_description">Problem Description / Project Scope *</label>
                        <textarea name="issue_description" id="issue_description" rows="4" required placeholder="Describe the fault symptoms, number of cameras/points, or technical consultation goal..." class="form-control">{{ old('issue_description') }}</textarea>
                        @error('issue_description') <span style="color:#fca5a5; font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="form-label" for="notes">Additional Access or Urgency Notes</label>
                        <input type="text" name="notes" id="notes" value="{{ old('notes') }}" placeholder="Optional site access hours, urgent deadline, etc." class="form-control">
                    </div>

                    <button type="submit" class="btn-primary" style="justify-content:center; padding:0.9rem;">
                        <i class="fas fa-check-circle"></i> Submit Service Booking
                    </button>
                </form>
            </div>
        </div>

        <!-- Track Existing Booking -->
        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.1rem; font-weight:700; margin-bottom:0.85rem; color:var(--emerald-bright);">
                    <i class="fas fa-search"></i> Track a Service Request
                </h2>
                <p style="font-size:0.86rem; color:var(--text-light); margin-bottom:1rem; line-height:1.5;">
                    Already booked an IT service? Check technician assignment, diagnostic estimate, and job progress.
                </p>
                <form action="{{ route('services.lookup') }}" method="POST" style="display:grid; gap:0.8rem;">
                    @csrf
                    <div>
                        <label class="form-label" style="font-size:0.82rem;">Service Reference #</label>
                        <input type="text" name="reference_number" required placeholder="e.g. SRV-20261215-XXXXXX" class="form-control">
                    </div>
                    <div>
                        <label class="form-label" style="font-size:0.82rem;">Booking Email</label>
                        <input type="email" name="email" required placeholder="you@example.com" class="form-control">
                    </div>
                    <button type="submit" class="btn-secondary" style="justify-content:center;">
                        <i class="fas fa-arrow-right"></i> Check Job Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function selectServiceCategory(key) {
        const select = document.getElementById('service_category');
        if (select) select.value = key;
        document.querySelectorAll('.service-pick-card').forEach(btn => {
            btn.style.borderColor = btn.dataset.cat === key ? 'var(--emerald-bright)' : 'rgba(255,255,255,0.12)';
        });
    }
    document.getElementById('service_category')?.addEventListener('change', function() {
        selectServiceCategory(this.value);
    });
</script>
@endsection
