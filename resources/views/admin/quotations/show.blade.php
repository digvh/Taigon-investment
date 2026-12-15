@extends('layouts.app')

@section('title', 'Manage Quotation ' . $quotation->reference_number . ' - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;">Quotation {{ $quotation->reference_number }}</h1>
            <p style="color:var(--text-light);">
                {{ $quotation->organization_name }} ({{ $quotation->organization_type_label }}) &bull; Status: <strong>{{ ucfirst($quotation->status) }}</strong>
            </p>
        </div>
        <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
            <a href="{{ route('quotations.pdf', ['quotation' => $quotation->id, 'token' => $quotation->access_token]) }}" class="btn-secondary">Preview PDF</a>
            <a href="{{ route('admin.quotations.index') }}" class="btn-secondary">All Quotations</a>
        </div>
    </div>

    @if($quotation->canConvert())
        <div class="glass-panel" style="padding:1.25rem; margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; border-color:rgba(16,185,129,0.5);">
            <div>
                <strong style="color:var(--emerald-bright);">Customer accepted this quotation!</strong>
                <div style="font-size:0.86rem; color:var(--text-mid);">Convert it into an official order and reserve product inventory.</div>
            </div>
            <form action="{{ route('admin.quotations.convert', $quotation) }}" method="POST">
                @csrf
                <button type="submit" class="btn-primary">
                    <i class="fas fa-exchange-alt"></i> Convert to Order
                </button>
            </form>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div style="margin-bottom:1.25rem; font-size:0.9rem; color:var(--text-mid);">
                <strong>Contact:</strong> {{ $quotation->contact_name }} ({{ $quotation->email }}, {{ $quotation->phone }})<br>
                <strong>Address:</strong> {{ $quotation->delivery_address ?: 'N/A' }} {{ $quotation->city ? ', ' . $quotation->city : '' }} {{ $quotation->region ? ', ' . $quotation->region : '' }}<br>
                <strong>Special Requirements:</strong> {{ $quotation->special_requirements ?: 'None' }}
            </div>

            <form action="{{ route('admin.quotations.update', $quotation) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="overflow-x:auto; margin-bottom:1.25rem;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Custom Unit Price (TShs)</th>
                                <th>Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quotation->items as $item)
                                <tr>
                                    <td>
                                        <strong>{{ $item->item_name }}</strong>
                                        @if($item->notes)
                                            <div style="font-size:0.78rem; color:var(--text-light);">{{ $item->notes }}</div>
                                        @endif
                                    </td>
                                    <td style="width:110px;">
                                        <input type="number" name="items[{{ $item->id }}][quantity]" min="1" value="{{ $item->quantity }}" required>
                                    </td>
                                    <td style="width:190px;">
                                        <input type="number" step="100" min="0" name="items[{{ $item->id }}][quoted_unit_price]" value="{{ $item->quoted_unit_price }}" required>
                                    </td>
                                    <td>TShs {{ number_format($item->line_total, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem;">
                    <div class="form-group">
                        <label>Discount Amount (TShs)</label>
                        <input type="number" step="100" min="0" name="discount_amount" value="{{ old('discount_amount', $quotation->discount_amount) }}">
                    </div>
                    <div class="form-group">
                        <label>Quotation Expiry Date</label>
                        <input type="date" name="valid_until" value="{{ old('valid_until', $quotation->valid_until?->format('Y-m-d') ?? now()->addDays(14)->format('Y-m-d')) }}">
                    </div>
                </div>

                <div class="form-group">
                    <label>Terms &amp; Conditions</label>
                    <textarea name="terms_conditions" rows="3" placeholder="Delivery timeline, payment terms (LPO/Bank/Mobile Money), warranty...">{{ old('terms_conditions', $quotation->terms_conditions ?: "1. Prices are in TShs and valid until the expiry date shown.\n2. Delivery within 24–72 hours in Arusha and major Tanzanian regions.\n3. Hardware includes manufacturer/local warranty.") }}</textarea>
                </div>

                <div class="form-group">
                    <label>Internal Admin Notes</label>
                    <textarea name="admin_notes" rows="2">{{ old('admin_notes', $quotation->admin_notes) }}</textarea>
                </div>

                <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
                    <button type="submit" name="send_to_customer" value="0" class="btn-secondary">
                        Save Draft Pricing
                    </button>
                    <button type="submit" name="send_to_customer" value="1" class="btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Quotation to Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
