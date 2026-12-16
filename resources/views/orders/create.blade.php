@extends('layouts.app')

@section('title', 'Checkout - Taigon Investments')

@section('content')

@if($errors->any())
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        @foreach($errors->all() as $error)
            {{ $error }}<br>
        @endforeach
    </div>
@endif
<style>
    .checkout-grid {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
        align-items: start;
    }
    .checkout-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .checkout-summary-card {
        position: sticky;
        top: 100px;
    }
    @media (max-width: 920px) {
        .checkout-grid {
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        .checkout-summary-card {
            position: static;
        }
    }
    @media (max-width: 580px) {
        .checkout-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<h1 style="font-size: 1.8rem; font-weight: 800; margin-bottom: 1.5rem; background: linear-gradient(135deg, #ffffff 0%, var(--emerald-bright) 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
    <i class="fas fa-truck" style="-webkit-text-fill-color: var(--emerald-bright);"></i> Checkout
</h1>

<div class="checkout-grid">
    <!-- Delivery Form -->
    <div style="background: var(--glass-bg); backdrop-filter: blur(18px); border-radius: var(--radius-xl); border: 1px solid var(--glass-border); overflow: hidden; box-shadow: var(--shadow-glass); color: #f8fafc;">
        <div style="padding: 1rem 1.5rem; background: rgba(255,255,255,0.05); border-bottom: 1px solid var(--glass-border); font-weight: 700; color: var(--emerald-bright);">
            <i class="fas fa-address-card"></i> Delivery Information
        </div>
        <div style="padding: 1.5rem;">
           @if(isset($savedAddresses) && $savedAddresses->count() > 0)
               <div style="margin-bottom: 1.25rem; padding: 0.9rem 1rem; border-radius: 12px; background: rgba(255,255,255,0.04); border: 1px solid var(--glass-border);">
                   <label style="display:block; margin-bottom:0.45rem; font-weight:700; font-size:0.85rem; color:#f8fafc;">
                       <i class="fas fa-map-marker-alt" style="color:var(--emerald-bright);"></i> Quick-fill from Saved Address
                   </label>
                   <select id="savedAddressSelector" class="form-control" style="width:100%; padding:0.6rem 0.85rem;">
                       <option value="">-- Choose a saved address --</option>
                       @foreach($savedAddresses as $addr)
                           <option value="{{ $addr->id }}"
                                   data-name="{{ $addr->recipient_name }}"
                                   data-phone="{{ $addr->phone }}"
                                   data-city="{{ $addr->city }}"
                                   data-region="{{ $addr->region }}"
                                   data-address="{{ $addr->address_line }}">
                               {{ $addr->label }} — {{ $addr->address_line }}, {{ $addr->city }} ({{ $addr->region }})
                           </option>
                       @endforeach
                   </select>
               </div>
           @endif
           <form action="{{ route('customer.orders.store') }}" method="POST">
                @csrf
                <div class="checkout-row">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">First Name *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->full_name ?? '') }}" placeholder="e.g. Juma" autocomplete="given-name" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('first_name') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Last Name *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" placeholder="e.g. Mollel" autocomplete="family-name" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('last_name') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="checkout-row">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="e.g. juma@example.com" autocomplete="email" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('email') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Phone *</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="e.g. +255 740 610 143" autocomplete="tel" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('phone') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="checkout-row">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">City *</label>
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="e.g. Arusha / Dar es Salaam" autocomplete="address-level2" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('city') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Region *</label>
                        <input type="text" name="state" value="{{ old('state') }}" placeholder="e.g. Arusha" autocomplete="address-level1" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('state') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Delivery Address *</label>
                    <textarea name="address" rows="2" placeholder="Street, ward, building or landmark (e.g. Njiro Block C, near Total Station)" autocomplete="street-address" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">{{ old('address', $user->address) }}</textarea>
                    @error('address') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                </div>
                @if(isset($deliveryZones) && $deliveryZones->count() > 0)
                    <div style="margin-bottom: 1rem;">
                        <label for="deliveryZoneSelect" style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Delivery Zone (Tanzania) *</label>
                        <select name="delivery_zone_id" id="deliveryZoneSelect" class="form-control" style="width:100%; padding: 0.75rem 1rem; border-radius: 12px;">
                            @foreach($deliveryZones as $zone)
                                <option value="{{ $zone->id }}"
                                        data-fee="{{ (float) $zone->fee }}"
                                        data-eta="{{ $zone->eta_label }}"
                                        data-region="{{ strtolower($zone->region) }}"
                                        data-cities="{{ strtolower((string) $zone->cities) }}"
                                        {{ (string) old('delivery_zone_id') === (string) $zone->id ? 'selected' : '' }}>
                                    {{ $zone->name }} — {{ $zone->fee > 0 ? 'TShs ' . number_format($zone->fee, 0) : 'Free' }} ({{ $zone->eta_label }})
                                </option>
                            @endforeach
                        </select>
                        @error('delivery_zone_id') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                @endif
                <div style="background: var(--surface-muted); border-radius: var(--radius-lg); padding: 1rem; margin: 1rem 0;">
                    <h4 style="font-size: 0.9rem; margin-bottom: 0.75rem;"><i class="fas fa-bell"></i> How would you like to receive order updates?</h4>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem;">
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border: 1.5px solid var(--border); border-radius: 2rem; cursor: pointer;">
                            <input type="radio" name="notification_method" value="email" checked> <i class="fas fa-envelope"></i> Email
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border: 1.5px solid var(--border); border-radius: 2rem; cursor: pointer;">
                            <input type="radio" name="notification_method" value="sms"> <i class="fas fa-sms"></i> SMS
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border: 1.5px solid var(--border); border-radius: 2rem; cursor: pointer;">
                            <input type="radio" name="notification_method" value="whatsapp"> <i class="fab fa-whatsapp"></i> WhatsApp
                        </label>
                        <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; border: 1.5px solid var(--border); border-radius: 2rem; cursor: pointer;">
                            <input type="radio" name="notification_method" value="both"> <i class="fas fa-bell-ring"></i> Both
                        </label>
                    </div>
                </div>

                @php
                    $codEnabled = config('payments.cod.enabled', true);
                    $codMaxAmount = config('payments.cod.max_amount');
                @endphp
                <div class="form-group" style="margin-bottom: 1.5rem; padding: 1.15rem; border: 1px solid rgba(16, 185, 129, 0.25); border-radius: 0.85rem; background: rgba(16, 185, 129, 0.04);">
                    <label class="form-label" style="margin-bottom: 0.75rem; display:block;"><i class="fas fa-credit-card"></i> Payment Method (Tanzania)</label>
                    <div style="display:grid; gap:0.6rem; margin-bottom:0.85rem;">
                        @foreach(\App\Models\Payment::METHODS as $methodKey => $methodLabel)
                            @php
                                $isCodDisabled = $methodKey === \App\Models\Payment::METHOD_COD && (!$codEnabled || ($codMaxAmount !== null && ($finalTotal ?? $total) > (float) $codMaxAmount));
                            @endphp
                            <label style="display:flex; align-items:center; justify-content:space-between; gap:0.75rem; padding:0.7rem 0.95rem; border:1.5px solid var(--border); border-radius:0.65rem; cursor:{{ $isCodDisabled ? 'not-allowed' : 'pointer' }}; opacity:{{ $isCodDisabled ? '0.55' : '1' }};">
                                <span style="display:flex; align-items:center; gap:0.6rem;">
                                    <input type="radio" name="payment_method" value="{{ $methodKey }}"
                                           {{ old('payment_method', \App\Models\Payment::METHOD_MOBILE_MONEY) === $methodKey && !$isCodDisabled ? 'checked' : '' }}
                                           {{ $isCodDisabled ? 'disabled' : '' }}
                                           onchange="toggleTanzaniaPaymentFields()">
                                    <span>{{ $methodLabel }}</span>
                                </span>
                                @if($isCodDisabled && $codMaxAmount !== null)
                                    <span style="font-size:0.75rem; color:#fca5a5;">Max TShs {{ number_format((float) $codMaxAmount, 0) }}</span>
                                @endif
                            </label>
                        @endforeach
                    </div>

                    <div id="mobileMoneyExtraFields" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:0.75rem;">
                        <div>
                            <label class="form-label" for="payment_channel" style="font-size:0.85rem;">Mobile Money Network</label>
                            <select name="payment_channel" id="payment_channel" class="form-control">
                                <option value="">Select Network</option>
                                @foreach(\App\Models\Payment::MOBILE_CHANNELS as $channelKey => $channelLabel)
                                    <option value="{{ $channelKey }}" {{ old('payment_channel') === $channelKey ? 'selected' : '' }}>{{ $channelLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label" for="payer_phone" style="font-size:0.85rem;">Mobile Money Number</label>
                            <input type="text" name="payer_phone" id="payer_phone" value="{{ old('payer_phone', Auth::user()->phone ?? '') }}" placeholder="e.g. 2557XXXXXXXX" class="form-control">
                        </div>
                    </div>
                    <script>
                        function toggleTanzaniaPaymentFields() {
                            const selected = document.querySelector('input[name="payment_method"]:checked');
                            const box = document.getElementById('mobileMoneyExtraFields');
                            if (!box) return;
                            box.style.display = (!selected || selected.value === 'mobile_money') ? 'grid' : 'none';
                        }
                        document.addEventListener('DOMContentLoaded', toggleTanzaniaPaymentFields);
                    </script>
                </div>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center; background: linear-gradient(135deg, var(--success), #059669);">
                    <i class="fas fa-check-circle"></i> Place Order
                </button>
            </form>
        </div>
    </div>

    <!-- Order Summary -->
    <div class="checkout-summary-card" style="background: var(--glass-bg); backdrop-filter: blur(18px); border-radius: var(--radius-xl); border: 1px solid var(--glass-border); overflow: hidden; box-shadow: var(--shadow-glass); height: fit-content; color: #f8fafc;">
        <div style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: #03130d; padding: 1rem 1.5rem; font-weight: 800;">
            <i class="fas fa-receipt"></i> Order Summary
        </div>
        <div style="padding: 1.5rem;">
            <div style="max-height: 300px; overflow-y: auto; margin-bottom: 1rem;">
                @foreach($cartItems as $item)
                    <div style="display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px solid var(--border); font-size: 0.85rem;">
                        <span>
                            {{ $item->product->name }} × {{ $item->quantity }}
                            @if($item->variant)
                                <small style="display:block; color:#64748b;">{{ $item->variant->name }}</small>
                            @endif
                        </span>
                        <span>TShs {{ number_format($item->quantity * $item->unit_price, 0) }}</span>
                    </div>
                @endforeach
            </div>
            <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--border);">
                <span>Subtotal</span>
                <span>TShs {{ number_format($summary['subtotal'] ?? $total, 0) }}</span>
            </div>
            @if(!empty($summary['discount']) && $summary['discount'] > 0 && !empty($summary['promotion']))
                <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--border); color:#059669; font-weight:600;">
                    <span>Coupon ({{ $summary['promotion']->code }})</span>
                    <span>-TShs {{ number_format($summary['discount'], 0) }}</span>
                </div>
            @endif
            <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--border);">
                <span>Delivery <small id="summaryDeliveryEta" style="color:#64748b;"></small></span>
                <span id="summaryDeliveryFee">{{ isset($deliveryZones) && $deliveryZones->first() && $deliveryZones->first()->fee > 0 ? 'TShs ' . number_format($deliveryZones->first()->fee, 0) : 'Free' }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-top: 1rem; margin-top: 0.5rem; font-weight: 800; font-size: 1.2rem; color: var(--emerald-bright);">
                <span>Total</span>
                <span id="summaryGrandTotal" data-merchandise-total="{{ (float) $total }}">TShs {{ number_format($total + (isset($deliveryZones) && $deliveryZones->first() ? (float) $deliveryZones->first()->fee : 0), 0) }}</span>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('savedAddressSelector')?.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    if (!opt || !opt.value) return;
    const fullName = (opt.dataset.name || '').trim().split(/\s+/);
    const first = fullName.shift() || '';
    const last = fullName.join(' ');
    const setVal = (name, val) => {
        const el = document.querySelector(`[name="${name}"]`);
        if (el && val !== undefined) el.value = val;
    };
    if (first) setVal('first_name', first);
    if (last) setVal('last_name', last);
    setVal('phone', opt.dataset.phone);
    setVal('city', opt.dataset.city);
    setVal('state', opt.dataset.region);
    setVal('address', opt.dataset.address);
    autoMatchZone();
});

function updateDeliverySummary() {
    const zoneSelect = document.getElementById('deliveryZoneSelect');
    const feeEl = document.getElementById('summaryDeliveryFee');
    const etaEl = document.getElementById('summaryDeliveryEta');
    const totalEl = document.getElementById('summaryGrandTotal');
    if (!zoneSelect || !feeEl || !totalEl) return;
    const opt = zoneSelect.options[zoneSelect.selectedIndex];
    const fee = opt ? parseFloat(opt.dataset.fee || '0') : 0;
    const eta = opt ? (opt.dataset.eta || '') : '';
    const base = parseFloat(totalEl.dataset.merchandiseTotal || '0');
    feeEl.textContent = fee > 0 ? 'TShs ' + Math.round(fee).toLocaleString() : 'Free';
    if (etaEl) etaEl.textContent = eta ? '(' + eta + ')' : '';
    totalEl.textContent = 'TShs ' + Math.round(base + fee).toLocaleString();
}

function autoMatchZone() {
    const zoneSelect = document.getElementById('deliveryZoneSelect');
    if (!zoneSelect) return;
    const city = (document.querySelector('[name="city"]')?.value || '').trim().toLowerCase();
    const region = (document.querySelector('[name="state"]')?.value || '').trim().toLowerCase();
    let matchedIndex = -1;
    Array.from(zoneSelect.options).forEach((opt, idx) => {
        if (matchedIndex !== -1) return;
        const cities = (opt.dataset.cities || '').split(',').map(s => s.trim()).filter(Boolean);
        if (city && cities.includes(city)) matchedIndex = idx;
    });
    if (matchedIndex === -1 && region) {
        Array.from(zoneSelect.options).forEach((opt, idx) => {
            if (matchedIndex !== -1) return;
            const zr = opt.dataset.region || '';
            if (zr === region || zr.includes(region) || region.includes(zr)) matchedIndex = idx;
        });
    }
    if (matchedIndex !== -1) zoneSelect.selectedIndex = matchedIndex;
    updateDeliverySummary();
}

document.getElementById('deliveryZoneSelect')?.addEventListener('change', updateDeliverySummary);
document.querySelector('[name="city"]')?.addEventListener('blur', autoMatchZone);
document.querySelector('[name="state"]')?.addEventListener('blur', autoMatchZone);
document.addEventListener('DOMContentLoaded', updateDeliverySummary);
</script>
@endsection
