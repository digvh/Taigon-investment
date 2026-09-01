<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: #2563eb; color: #ffffff; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 700; }
        .header p { margin: 8px 0 0; opacity: 0.9; font-size: 14px; }
        .content { padding: 30px 20px; }
        .greeting { font-size: 18px; font-weight: 600; color: #1e293b; }
        .tracking-box { background: #f8fafc; border-left: 4px solid #2563eb; padding: 16px; margin: 20px 0; }
        .tracking-box strong { display: block; font-size: 12px; color: #64748b; text-transform: uppercase; }
        .tracking-box span { font-size: 18px; font-weight: 700; color: #1e293b; letter-spacing: 1px; }
        .order-table { width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px; }
        .order-table th { text-align: left; border-bottom: 2px solid #e2e8f0; padding: 10px 0; color: #64748b; }
        .order-table td { border-bottom: 1px solid #f1f5f9; padding: 12px 0; color: #334155; }
        .order-table .total-row td { border-top: 2px solid #1e293b; padding-top: 16px; font-weight: 700; font-size: 16px; }
        .order-table .price-col { text-align: right; }
        .details-box { background: #f8fafc; border-radius: 8px; padding: 16px; margin-top: 16px; font-size: 14px; }
        .details-box h3 { margin: 0 0 8px 0; font-size: 14px; color: #64748b; text-transform: uppercase; }
        .details-box p { margin: 4px 0; color: #1e293b; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Taigon Investments</h1>
            <p>Thank you for your order!</p>
        </div>

        <!-- Content -->
        <div class="content">
            <p class="greeting">Hello {{ $order->first_name }},</p>
            <p style="color: #64748b; margin-top: 4px;">Your order has been placed successfully.</p>

            <div class="tracking-box">
                <strong>Order Token / Tracking ID</strong>
                <span>{{ $order->tracking_id }}</span>
            </div>

            <table class="order-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align: right;">Qty</th>
                        <th style="text-align: right;">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orderItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td class="price-col">{{ $item->quantity }}</td>
                        <td class="price-col">TShs {{ number_format($item->price, 0) }}</td>
                    </tr>
                    @endforeach
                    <tr class="total-row">
                        <td colspan="2">Total</td>
                        <td class="price-col">TShs {{ number_format($total, 0) }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="details-box">
                <h3>Delivery Details</h3>
                <p><strong>{{ $order->first_name }} {{ $order->last_name }}</strong></p>
                <p>{{ $order->address }}, {{ $order->city }}, {{ $order->state }}</p>
                <p><strong>Phone:</strong> {{ $order->phone }}</p>
                <p><strong>Email:</strong> {{ $order->email }}</p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} Taigon Investments. All rights reserved.<br>
            If you have any questions, contact our support.
        </div>
    </div>
</body>
</html>
