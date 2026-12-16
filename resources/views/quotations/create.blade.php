@extends('layouts.app')

@section('title', ($isBulkOrder ? 'Bulk Order Request' : 'Request for Quotation (RFQ)') . ' - Taigon Investments')

@section('content')
<div class="rfq-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:1.75rem;">
        <div>
            <h1 style="font-size:1.9rem; font-weight:800;">
                <i class="fas {{ $isBulkOrder ? 'fa-boxes' : 'fa-file-invoice-dollar' }}" style="color:var(--emerald-bright);"></i>
                {{ $isBulkOrder ? 'Institutional & Bulk Order Request' : 'Request for Quotation (RFQ)' }}
            </h1>
            <p style="color:var(--text-light);">
                Tailored procurement for schools, universities, hotels, hospitals, offices, government institutions, and ISPs across Tanzania.
            </p>
        </div>
        <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
            @if(!$isBulkOrder)
                <a href="{{ route('bulk-orders.create') }}" class="btn-secondary">
                    <i class="fas fa-boxes"></i> Switch to Bulk Order
                </a>
            @else
                <a href="{{ route('quotations.create') }}" class="btn-secondary">
                    <i class="fas fa-file-invoice"></i> Standard RFQ
                </a>
            @endif
            @auth
                <a href="{{ route('customer.quotations.index') }}" class="btn-secondary">My Quotations</a>
            @endauth
        </div>
    </div>

    <div style="display:grid; grid-template-columns: 1.7fr 0.9fr; gap: 1.75rem; align-items:start;" class="rfq-layout">
        <div class="glass-panel" style="padding:1.75rem;">
            <form action="{{ route('quotations.store') }}" method="POST">
                @csrf
                <div style="position:absolute; left:-9999px; opacity:0; height:0; overflow:hidden;" aria-hidden="true">
                    <input type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="is_bulk_order" value="{{ $isBulkOrder ? 1 : 0 }}">

                <h2 style="font-size:1.15rem; margin-bottom:1rem; color:var(--emerald-bright);">
                    1. Organization &amp; Contact Details
                </h2>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem;">
                    <div class="form-group">
                        <label>Organization / Institution Name *</label>
                        <input type="text" name="organization_name" value="{{ old('organization_name') }}" required placeholder="e.g. Arusha Technical College">
                    </div>

                    <div class="form-group">
                        <label>Organization Type *</label>
                        <select name="organization_type" required>
                            @foreach($organizationTypes as $typeKey => $typeLabel)
                                <option value="{{ $typeKey }}" {{ old('organization_type') === $typeKey ? 'selected' : '' }}>
                                    {{ $typeLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Contact Person *</label>
                        <input type="text" name="contact_name" value="{{ old('contact_name', Auth::user()?->full_name ?: Auth::user()?->username) }}" placeholder="e.g. Procurement Officer / Amina Hassan" required>
                    </div>

                    <div class="form-group">
                        <label>Official Email *</label>
                        <input type="email" name="email" value="{{ old('email', Auth::user()?->email) }}" placeholder="e.g. procurement@company.co.tz" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" value="{{ old('phone', Auth::user()?->phone) }}" required placeholder="+255 7XX XXX XXX">
                    </div>

                    <div class="form-group">
                        <label>City / Town</label>
                        <input type="text" name="city" value="{{ old('city', 'Arusha') }}" placeholder="e.g. Arusha">
                    </div>

                    <div class="form-group">
                        <label>Region</label>
                        <input type="text" name="region" value="{{ old('region', 'Arusha') }}" placeholder="e.g. Arusha">
                    </div>

                    <div class="form-group">
                        <label>Delivery Address</label>
                        <input type="text" name="delivery_address" value="{{ old('delivery_address', Auth::user()?->address) }}" placeholder="e.g. Plot 14, Industrial Area">
                    </div>
                </div>

                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin:1.25rem 0 0.85rem;">
                    <h2 style="font-size:1.15rem; color:var(--emerald-bright); margin:0;">
                        2. Hardware Items &amp; Quantities
                    </h2>
                    <button type="button" id="addRfqItemBtn" class="btn-secondary" style="padding:0.45rem 0.9rem; font-size:0.82rem;">
                        + Add Another Item
                    </button>
                </div>

                <div id="rfqItemsList" style="display:grid; gap:0.85rem; margin-bottom:1.25rem;">
                    <div class="rfq-item-row">
                        <select name="items[0][product_id]" class="rfq-product-select">
                            <option value="">-- Select Catalog Product (or enter custom below) --</option>
                            @foreach($products as $prod)
                                <option value="{{ $prod->id }}" {{ $preselectedProductId === $prod->id ? 'selected' : '' }}>
                                    {{ $prod->name }} ({{ $prod->sku ?: ('#' . $prod->id) }}) — TShs {{ number_format($prod->promotional_price, 0) }}
                                </option>
                            @endforeach
                        </select>
                        <input type="text" name="items[0][custom_name]" placeholder="Custom item (if not listed)">
                        <input type="number" name="items[0][quantity]" min="1" value="{{ $isBulkOrder ? 10 : 1 }}" required placeholder="Qty">
                        <input type="text" name="items[0][notes]" placeholder="Specs / notes (optional)">
                        <button type="button" class="btn-danger remove-rfq-row" style="padding:0.55rem 0.8rem;">&times;</button>
                    </div>
                </div>

                <div class="form-group">
                    <label>Special Requirements, Installation, or Delivery Timeline</label>
                    <textarea name="special_requirements" rows="3" placeholder="Include installation needs, tender/LPO terms, warranty expectations, or target delivery date...">{{ old('special_requirements') }}</textarea>
                </div>

                <label style="display:inline-flex; align-items:center; gap:0.5rem; margin-bottom:1.25rem; cursor:pointer;">
                    <input type="checkbox" name="is_bulk_order" value="1" {{ old('is_bulk_order', $isBulkOrder) ? 'checked' : '' }} style="width:auto;">
                    Flag this request as a Bulk / Institutional Procurement Order
                </label>

                <button type="submit" class="btn-primary" style="width:100%; justify-content:center;">
                    <i class="fas fa-paper-plane"></i> Submit Quotation Request
                </button>
            </form>
        </div>

        <div style="display:grid; gap:1.25rem;">
            <div class="glass-panel" style="padding:1.5rem;">
                <h3 style="font-size:1.05rem; margin-bottom:0.75rem; color:var(--emerald-bright);">
                    <i class="fas fa-search"></i> Track Existing Quotation
                </h3>
                <form action="{{ route('quotations.lookup') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Quotation Reference #</label>
                        <input type="text" name="reference_number" placeholder="RFQ-20261215-XXXXX" required>
                    </div>
                    <div class="form-group">
                        <label>Contact Email</label>
                        <input type="email" name="email" placeholder="procurement@organization.co.tz" required>
                    </div>
                    <button type="submit" class="btn-secondary" style="width:100%; justify-content:center;">
                        Check Quotation Status
                    </button>
                </form>
            </div>

            <div class="glass-panel" style="padding:1.5rem;">
                <h3 style="font-size:1.05rem; margin-bottom:0.75rem; color:var(--emerald-bright);">
                    <i class="fas fa-building"></i> Who We Serve
                </h3>
                <ul style="display:grid; gap:0.45rem; color:var(--text-mid); font-size:0.88rem;">
                    <li><i class="fas fa-check" style="color:var(--emerald-bright);"></i> Schools &amp; Universities (Labs &amp; Projectors)</li>
                    <li><i class="fas fa-check" style="color:var(--emerald-bright);"></i> Hotels &amp; Lodges (Wi-Fi &amp; CCTV Systems)</li>
                    <li><i class="fas fa-check" style="color:var(--emerald-bright);"></i> Hospitals &amp; Clinics (Workstations &amp; Printers)</li>
                    <li><i class="fas fa-check" style="color:var(--emerald-bright);"></i> Offices, NGOs &amp; Government Institutions</li>
                    <li><i class="fas fa-check" style="color:var(--emerald-bright);"></i> ISPs &amp; Enterprise Network Deployments</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .rfq-item-row {
        display: grid;
        grid-template-columns: 1.8fr 1.2fr 85px 1.2fr auto;
        gap: 0.5rem;
        align-items: center;
        padding: 0.75rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    @media (max-width: 960px) {
        .rfq-layout { grid-template-columns: 1fr !important; }
        .rfq-item-row { grid-template-columns: 1fr !important; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowIdx = 1;
    const list = document.getElementById('rfqItemsList');
    const firstSelect = document.querySelector('.rfq-product-select');
    const optionsHtml = firstSelect ? firstSelect.innerHTML : '';

    document.getElementById('addRfqItemBtn')?.addEventListener('click', function() {
        const row = document.createElement('div');
        row.className = 'rfq-item-row';
        row.innerHTML = `
            <select name="items[${rowIdx}][product_id]" class="rfq-product-select">${optionsHtml}</select>
            <input type="text" name="items[${rowIdx}][custom_name]" placeholder="Custom item (if not listed)">
            <input type="number" name="items[${rowIdx}][quantity]" min="1" value="1" required placeholder="Qty">
            <input type="text" name="items[${rowIdx}][notes]" placeholder="Specs / notes (optional)">
            <button type="button" class="btn-danger remove-rfq-row" style="padding:0.55rem 0.8rem;">&times;</button>
        `;
        row.querySelector('select').selectedIndex = 0;
        list.appendChild(row);
        rowIdx++;
    });

    list?.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-rfq-row')) {
            if (list.querySelectorAll('.rfq-item-row').length > 1) {
                e.target.closest('.rfq-item-row').remove();
            }
        }
    });
});
</script>
@endsection
