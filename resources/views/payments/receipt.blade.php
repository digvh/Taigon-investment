<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment Receipt {{ $payment->transaction_reference }} - Taigon Investments</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            padding: 2rem 1rem;
        }
        .sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }
        .actions {
            max-width: 820px;
            margin: 0 auto 1rem;
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.6rem 1.15rem;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.88rem;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
        }
        .btn-primary {
            background: #059669;
            border-color: #059669;
            color: #ffffff;
        }
        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #e2e8f0;
            margin-bottom: 1.75rem;
        }
        .brand-meta { font-size: 0.85rem; color: #475569; line-height: 1.6; margin-top: 0.65rem; }
        .doc-meta { text-align: right; }
        .doc-meta h1 { font-size: 1.65rem; color: #00235e; letter-spacing: 0.04em; }
        .doc-meta p { font-size: 0.88rem; color: #475569; margin-top: 0.25rem; }
        .status-pill {
            display: inline-block;
            margin-top: 0.45rem;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.75rem; }
        .box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 1rem 1.25rem; font-size: 0.88rem; line-height: 1.65; }
        .box h3 { font-size: 0.78rem; text-transform: uppercase; color: #059669; margin-bottom: 0.4rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 1.5rem; }
        th, td { padding: 0.8rem 0.9rem; border-bottom: 1px solid #e2e8f0; text-align: left; font-size: 0.9rem; }
        th { background: #f8fafc; color: #334155; font-size: 0.8rem; text-transform: uppercase; }
        .num { text-align: right; }
        .total-line { display: flex; justify-content: flex-end; gap: 2rem; font-size: 1.1rem; font-weight: 800; color: #00235e; padding-top: 0.75rem; border-top: 2px solid #0f172a; }
        .footer-note { margin-top: 2rem; padding-top: 1rem; border-top: 1px solid #e2e8f0; font-size: 0.82rem; color: #64748b; text-align: center; }
        @media print {
            body { background: #fff; padding: 0; }
            .actions { display: none; }
            .sheet { box-shadow: none; border: none; padding: 0.5rem; }
        }
    </style>
</head>
<body>
    @if(empty($isDownload))
    <div class="actions">
        <a href="{{ route('customer.payments.show', $payment) }}" class="btn">Back to Payment</a>
        <a href="{{ route('customer.payments.receipt', ['payment' => $payment->id, 'download' => 1]) }}" class="btn">Download File</a>
        <button type="button" onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
    </div>
    @endif

    <div class="sheet">
        <div class="header-row">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 460 120" width="220" height="58">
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
                <div class="brand-meta">
                    Arusha, Tanzania<br>
                    Phone: +255 740 610 143<br>
                    Email: info@taigoninvestment.co.tz
                </div>
            </div>
            <div class="doc-meta">
                <h1>PAYMENT RECEIPT</h1>
                <p><strong>Receipt Ref:</strong> {{ $payment->transaction_reference }}</p>
                @if($payment->order)
                    <p><strong>Order Tracking:</strong> {{ $payment->order->tracking_id }}</p>
                @endif
                <p><strong>Date:</strong> {{ ($payment->paid_at ?? $payment->created_at)->format('M d, Y H:i') }}</p>
                <span class="status-pill">{{ strtoupper(str_replace('_', ' ', $payment->status)) }}</span>
            </div>
        </div>

        <div class="grid">
            <div class="box">
                <h3>Customer Details</h3>
                @if($payment->order)
                    <strong>{{ $payment->order->first_name }} {{ $payment->order->last_name }}</strong><br>
                    {{ $payment->order->address }}<br>
                    {{ $payment->order->city }}, {{ $payment->order->state }}<br>
                    Phone: {{ $payment->payer_phone ?: $payment->order->phone }}<br>
                    Email: {{ $payment->order->email }}
                @endif
            </div>
            <div class="box">
                <h3>Payment Details</h3>
                <strong>Method:</strong> {{ $payment->method_label }}<br>
                @if($payment->channel_label)
                    <strong>Channel:</strong> {{ $payment->channel_label }}<br>
                @endif
                @if($payment->provider_reference)
                    <strong>Provider Reference:</strong> {{ $payment->provider_reference }}<br>
                @endif
                <strong>Currency:</strong> {{ $payment->currency }}<br>
                @if($payment->refund_status)
                    <strong>Refund Status:</strong> {{ ucwords(str_replace('_', ' ', $payment->refund_status)) }} ({{ $payment->currency }} {{ number_format($payment->refunded_amount ?? 0, 0) }})
                @endif
            </div>
        </div>

        @if($payment->order && $payment->order->items->count())
        <table>
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th class="num">Qty</th>
                    <th class="num">Unit Price</th>
                    <th class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($payment->order->items as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->product->name ?? ('Product #' . $item->product_id) }}</strong>
                            @if($item->variant_name)
                                <div style="font-size:0.8rem; color:#475569;">Configuration: {{ $item->variant_name }}</div>
                            @endif
                        </td>
                        <td class="num">{{ $item->quantity }}</td>
                        <td class="num">{{ $payment->currency }} {{ number_format($item->price, 0) }}</td>
                        <td class="num">{{ $payment->currency }} {{ number_format($item->quantity * $item->price, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        <div class="total-line">
            <span>Amount {{ $payment->isPaid() ? 'Paid' : 'Due' }}:</span>
            <span>{{ $payment->currency }} {{ number_format($payment->amount, 0) }}</span>
        </div>

        <div class="footer-note">
            Thank you for doing business with Taigon Investments &bull; Flexible Technology, Arusha, Tanzania.
        </div>
    </div>
</body>
</html>
