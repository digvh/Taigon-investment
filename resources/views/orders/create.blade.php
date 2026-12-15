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
<h1 style="font-size: 1.8rem; font-weight: 700; margin-bottom: 2rem; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); -webkit-text-fill-color: transparent;">
    <i class="fas fa-truck"></i> Checkout
</h1>

<div style="display: grid; grid-template-columns: 1fr 380px; gap: 2rem;">
    <!-- Delivery Form -->
    <div style="background: white; border-radius: var(--radius-xl); border: 1px solid var(--border); overflow: hidden; box-shadow: var(--shadow-md);">
        <div style="padding: 1rem 1.5rem; background: var(--surface-muted); border-bottom: 1px solid var(--border); font-weight: 700;">
            <i class="fas fa-address-card"></i> Delivery Information
        </div>
        <div style="padding: 1.5rem;">
           @if(isset($savedAddresses) && $savedAddresses->count() > 0)
               <div style="margin-bottom: 1.25rem; padding: 0.9rem 1rem; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0;">
                   <label style="display:block; margin-bottom:0.45rem; font-weight:700; font-size:0.85rem; color:#0f172a;">
                       <i class="fas fa-map-marker-alt" style="color:#059669;"></i> Quick-fill from Saved Address
                   </label>
                   <select id="savedAddressSelector" style="width:100%; padding:0.6rem 0.85rem; border:1.5px solid #cbd5e1; border-radius:10px; color:#0f172a; background:#fff;">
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
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">First Name *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->full_name ?? '') }}" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('first_name') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Last Name *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('last_name') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Email *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('email') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Phone *</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('phone') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">City *</label>
                        <input type="text" name="city" value="{{ old('city') }}" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('city') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Region *</label>
                        <input type="text" name="state" value="{{ old('state') }}" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">
                        @error('state') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 500; font-size: 0.85rem;">Delivery Address *</label>
                    <textarea name="address" rows="2" required style="width:100%; padding: 0.75rem 1rem; border: 1.5px solid var(--border); border-radius: 12px;">{{ old('address', $user->address) }}</textarea>
                    @error('address') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                </div>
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
    <div style="background: white; border-radius: var(--radius-xl); border: 1px solid var(--border); overflow: hidden; box-shadow: var(--shadow-md); height: fit-content; position: sticky; top: 100px;">
        <div style="background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; padding: 1rem 1.5rem; font-weight: 700;">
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
                <span>Delivery</span>
                <span>Free</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding-top: 1rem; margin-top: 0.5rem; font-weight: 800; font-size: 1.2rem; color: var(--primary-dark);">
                <span>Total</span>
                <span>TShs {{ number_format($total, 0) }}</span>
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
});
</script>
@endsection
