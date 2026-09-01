<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Update</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px; }
        .container { max-width: 640px; margin: 0 auto; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); overflow: hidden; }
        .header { background: #2563eb; color: #ffffff; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 700; }
        .header p { margin: 8px 0 0; opacity: 0.9; font-size: 14px; }
        .content { padding: 30px 20px; }
        .greeting { font-size: 18px; font-weight: 600; color: #1e293b; }
        .status-box { background: #f8fafc; border-left: 4px solid #2563eb; padding: 16px; margin: 20px 0; }
        .status-box strong { display: block; font-size: 12px; color: #64748b; text-transform: uppercase; }
        .status-box span { font-size: 18px; font-weight: 700; color: #1e293b; }
        .tracking-box { background: #f1f5f9; border-radius: 6px; padding: 10px 16px; margin-top: 12px; font-size: 14px; }
        .tracking-box span { font-weight: 700; letter-spacing: 1px; }
        .footer { text-align: center; padding: 20px; font-size: 12px; color: #94a3b8; border-top: 1px solid #e2e8f0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Taigon Investments</h1>
            <p>Order Status Update</p>
        </div>

        <div class="content">
            <p class="greeting">Hello {{ $order->first_name }},</p>
            <p style="color: #64748b; margin-top: 4px;">The status of your order has been updated.</p>

            <div class="status-box">
                <strong>Previous Status</strong>
                <p style="margin: 4px 0 12px;">{{ $oldStatus }}</p>
                <strong>Current Status</strong>
                <span>{{ $newStatus }}</span>
            </div>

            <div class="tracking-box">
                <strong>Order Token / Tracking ID</strong><br>
                <span>{{ $order->tracking_id }}</span>
            </div>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Taigon Investments. All rights reserved.
        </div>
    </div>
</body>
</html>
