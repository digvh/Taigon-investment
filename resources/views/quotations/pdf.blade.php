<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quotation {{ $quotation->reference_number }} - Taigon Investments</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; background: #f1f5f9; color: #0f172a; padding: 2rem 1rem; }
        .actions { max-width: 840px; margin: 0 auto 1rem; display: flex; justify-content: flex-end; gap: 0.75rem; }
        .btn { padding: 0.6rem 1.15rem; border-radius: 999px; border: 1px solid #cbd5e1; background: #fff; color: #0f172a; text-decoration: none; font-weight: 600; font-size: 0.88rem; cursor: pointer; }
        .btn-primary { background: #059669; border-color: #059669; color: #fff; }
        .sheet { max-width: 840px; margin: 0 auto; background: #fff; border-radius: 16px; padding: 2.5rem; border: 1px solid #e2e8f0; }
        .top { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1.25rem; padding-bottom: 1.5rem; border-bottom: 2px solid #e2e8f0; margin-bottom: 1.75rem; }
        .meta { text-align: right; font-size: 0.9rem; color: #475569; }
        .meta h1 { font-size: 1.65rem; color: #00235e; margin-bottom: 0.3rem; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; margin-bottom: 1.75rem; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1rem; font-size: 0.88rem; line-height: 1.6; }
        .box h3 { font-size: 0.76rem; text-transform: uppercase; color: #059669; margin-bottom: 0.35rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        th, td { padding: 0.85rem; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 0.9rem; }
        th { background: #f8fafc; font-size: 0.78rem; text-transform: uppercase; color: #334155; }
        .num { text-align: right; }
        .totals { margin-left: auto; max-width: 310px; display: grid; gap: 0.45rem; }
        .t-row { display: flex; justify-content: space-between; font-size: 0.92rem; }
        .t-final { font-size: 1.15rem; font-weight: 800; color: #00235e; padding-top: 0.55rem; border-top: 2px solid #0f172a; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .sheet { border: none; padding: 0.5rem; }
        }
    </style>
</head>
<body>
    @if(empty($isDownload))
        <div class="actions">
            <a href="{{ route('quotations.show', ['quotation' => $quotation->id, 'token' => $quotation->access_token]) }}" class="btn">Back to Quote</a>
            <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
        </div>
    @endif

    <div class="sheet">
        <div class="top">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 460 120" width="230" height="60">
                    <g transform="translate(6, 0)">
                        <path d="M 96.4 33.55 A 45 45 0 1 0 93.44 90.11" fill="none" stroke="#009846" stroke-width="11" stroke-linecap="round"/>
                        <path d="M 25 62 C 33 46, 52 40, 74 37 C 87 35, 97 29, 102 22 C 103 33, 93 43, 76 46 C 56 50, 40 55, 25 62 Z" fill="#00235e"/>
                        <path d="M 52 53.5 L 68 49.5 L 68 91.5 L 52 95 Z" fill="#00235e"/>
                    </g>
                    <g font-family="Inter, Segoe UI, sans-serif">
                        <text x="128" y="58" font-size="44" font-weight="900" fill="#00235e">TAIGON</text>
                        <text x="130" y="82" font-size="18.5" font-weight="700" letter-spacing="4.6" fill="#0b3d91">INVESTMENTS</text>
                        <text x="131" y="102" font-size="10.8" font-weight="600" letter-spacing="3.6" fill="#475569">FLEXIBLE TECHNOLOGY</text>
                    </g>
                </svg>
                <div style="font-size:0.84rem; color:#475569; margin-top:0.5rem;">
                    Arusha, Tanzania &bull; +255 740 610 143 &bull; info@taigoninvestment.co.tz
                </div>
            </div>
            <div class="meta">
                <h1>PROFORMA QUOTATION</h1>
                <p><strong>Ref #:</strong> {{ $quotation->reference_number }}</p>
                <p><strong>Date:</strong> {{ $quotation->created_at->format('M d, Y') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($quotation->status) }}</p>
                <p><strong>Valid Until:</strong> {{ $quotation->valid_until ? $quotation->valid_until->format('M d, Y') : 'To be confirmed' }}</p>
            </div>
        </div>

        <div class="grid">
            <div class="box">
                <h3>Prepared For</h3>
                <strong>{{ $quotation->organization_name }}</strong> ({{ $quotation->organization_type_label }})<br>
                Attn: {{ $quotation->contact_name }}<br>
                {{ $quotation->email }} &bull; {{ $quotation->phone }}<br>
                {{ $quotation->delivery_address }} {{ $quotation->city ? ', ' . $quotation->city : '' }}
            </div>
            <div class="box">
                <h3>Requirements &amp; Notes</h3>
                {{ $quotation->special_requirements ?: 'Standard Taigon Investments hardware procurement & warranty.' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th class="num">Qty</th>
                    <th class="num">Unit Price</th>
                    <th class="num">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quotation->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->item_name }}</strong>
                            @if($item->notes)
                                <div style="font-size:0.8rem; color:#64748b;">{{ $item->notes }}</div>
                            @endif
                        </td>
                        <td class="num">{{ $item->quantity }}</td>
                        <td class="num">TShs {{ number_format($item->quoted_unit_price, 0) }}</td>
                        <td class="num">TShs {{ number_format($item->line_total, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="t-row">
                <span>Subtotal</span>
                <span>TShs {{ number_format($quotation->subtotal_amount, 0) }}</span>
            </div>
            @if((float) $quotation->discount_amount > 0)
                <div class="t-row" style="color:#059669;">
                    <span>Discount</span>
                    <span>-TShs {{ number_format($quotation->discount_amount, 0) }}</span>
                </div>
            @endif
            <div class="t-row t-final">
                <span>Total</span>
                <span>TShs {{ number_format($quotation->total_amount, 0) }}</span>
            </div>
        </div>

        @if($quotation->terms_conditions)
            <div style="margin-top:2rem; padding:1rem; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; font-size:0.84rem; line-height:1.6;">
                <strong>Terms &amp; Conditions:</strong><br>
                {!! nl2br(e($quotation->terms_conditions)) !!}
            </div>
        @endif
    </div>
</body>
</html>
