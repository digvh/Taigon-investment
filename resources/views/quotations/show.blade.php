@extends('layouts.app')

@section('title', 'Quotation ' . $quotation->reference_number . ' - Taigon Investments')

@section('content')
<div style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;">
                <i class="fas fa-file-invoice" style="color:var(--emerald-bright);"></i>
                Quotation {{ $quotation->reference_number }}
            </h1>
            <p style="color:var(--text-light);">
                {{ $quotation->organization_name }} ({{ $quotation->organization_type_label }}) &bull;
                Status: <strong style="color:var(--emerald-bright);">{{ ucfirst($quotation->status) }}</strong>
            </p>
        </div>

        <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
            <a href="{{ route('quotations.pdf', ['quotation' => $quotation->id, 'token' => $token]) }}" class="btn-secondary">
                <i class="fas fa-print"></i> Print / Save PDF
            </a>
            <a href="{{ route('quotations.pdf', ['quotation' => $quotation->id, 'token' => $token, 'download' => 1]) }}" class="btn-secondary">
                <i class="fas fa-download"></i> Download Quote
            </a>
        </div>
    </div>

    <div class="glass-panel" style="padding:1.5rem; margin-bottom:1.5rem;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:1rem; margin-bottom:1.5rem; font-size:0.9rem;">
            <div>
                <div style="color:var(--text-light); font-size:0.78rem;">Contact Person</div>
                <strong>{{ $quotation->contact_name }}</strong>
                <div style="color:var(--text-mid);">{{ $quotation->email }} &bull; {{ $quotation->phone }}</div>
            </div>
            <div>
                <div style="color:var(--text-light); font-size:0.78rem;">Delivery Location</div>
                <div>{{ $quotation->delivery_address ?: 'To be confirmed' }}</div>
                <div style="color:var(--text-mid);">{{ $quotation->city }} {{ $quotation->region ? ', ' . $quotation->region : '' }}</div>
            </div>
            <div>
                <div style="color:var(--text-light); font-size:0.78rem;">Validity</div>
                <strong>{{ $quotation->valid_until ? $quotation->valid_until->format('M d, Y') : 'Pending review' }}</strong>
                @if($quotation->isExpired())
                    <div style="color:var(--danger); font-size:0.8rem;">Expired</div>
                @endif
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Quoted Unit Price</th>
                        <th>Line Total</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quotation->items as $item)
                        <tr>
                            <td><strong>{{ $item->item_name }}</strong></td>
                            <td>{{ $item->quantity }}</td>
                            <td>TShs {{ number_format($item->quoted_unit_price, 0) }}</td>
                            <td>TShs {{ number_format($item->line_total, 0) }}</td>
                            <td style="color:var(--text-light);">{{ $item->notes ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top:1.25rem; margin-left:auto; max-width:320px; display:grid; gap:0.4rem;">
            <div style="display:flex; justify-content:space-between;">
                <span>Subtotal</span>
                <span>TShs {{ number_format($quotation->subtotal_amount, 0) }}</span>
            </div>
            @if((float) $quotation->discount_amount > 0)
                <div style="display:flex; justify-content:space-between; color:var(--emerald-bright);">
                    <span>Negotiated Discount</span>
                    <span>-TShs {{ number_format($quotation->discount_amount, 0) }}</span>
                </div>
            @endif
            <div style="display:flex; justify-content:space-between; font-size:1.2rem; font-weight:800; padding-top:0.5rem; border-top:1px solid rgba(255,255,255,0.12);">
                <span>Quoted Total</span>
                <span style="color:#38bdf8;">TShs {{ number_format($quotation->total_amount, 0) }}</span>
            </div>
        </div>

        @if($quotation->terms_conditions)
            <div style="margin-top:1.5rem; padding:1rem; border-radius:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08);">
                <strong style="color:var(--emerald-bright); display:block; margin-bottom:0.35rem;">Terms &amp; Conditions</strong>
                <p style="color:var(--text-mid); white-space:pre-line; font-size:0.88rem;">{{ $quotation->terms_conditions }}</p>
            </div>
        @endif

        @if($quotation->canRespond())
            <div style="display:flex; gap:0.85rem; flex-wrap:wrap; margin-top:1.5rem;">
                <form action="{{ route('quotations.accept', ['quotation' => $quotation->id, 'token' => $token]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-check"></i> Accept Quotation
                    </button>
                </form>
                <form action="{{ route('quotations.reject', ['quotation' => $quotation->id, 'token' => $token]) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-danger" onclick="return confirm('Decline this quotation?')">
                        <i class="fas fa-times"></i> Reject Quotation
                    </button>
                </form>
            </div>
        @endif

        @if($quotation->convertedOrder)
            <div class="alert alert-success" style="margin-top:1.25rem; margin-bottom:0;">
                This quotation was converted to Order <strong>{{ $quotation->convertedOrder->tracking_id }}</strong>.
            </div>
        @endif
    </div>
</div>
@endsection
