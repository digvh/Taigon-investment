<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $heading }}</title>
</head>
<body style="font-family: 'Inter', Arial, sans-serif; background:#f1f5f9; color:#0f172a; margin:0; padding:24px;">
    <div style="max-width:600px; margin:0 auto; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e2e8f0;">
        <div style="background:linear-gradient(135deg, #00235e 0%, #059669 100%); padding:20px 24px; color:#ffffff;">
            <div style="font-size:20px; font-weight:800; letter-spacing:0.04em;">TAIGON INVESTMENTS</div>
            <div style="font-size:12px; opacity:0.9;">Flexible Technology &bull; Arusha, Tanzania</div>
        </div>
        <div style="padding:24px;">
            <h1 style="font-size:20px; color:#00235e; margin:0 0 12px 0;">{{ $heading }}</h1>
            <p style="font-size:15px; line-height:1.6; color:#334155; margin:0 0 18px 0;">{{ $bodyText }}</p>

            @if(!empty($details))
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px 16px; margin-bottom:20px;">
                    @foreach($details as $label => $value)
                        <div style="display:flex; justify-content:space-between; font-size:14px; padding:4px 0; border-bottom:1px solid #e2e8f0;">
                            <span style="color:#64748b;">{{ $label }}</span>
                            <strong style="color:#0f172a;">{{ $value }}</strong>
                        </div>
                    @endforeach
                </div>
            @endif

            @if(!empty($actionUrl))
                <div style="margin-top:20px;">
                    <a href="{{ $actionUrl }}" style="display:inline-block; background:#059669; color:#ffffff; text-decoration:none; padding:10px 20px; border-radius:8px; font-weight:700; font-size:14px;">
                        {{ $actionLabel ?: 'View Details' }}
                    </a>
                </div>
            @endif
        </div>
        <div style="background:#f8fafc; padding:14px 24px; font-size:12px; color:#64748b; border-top:1px solid #e2e8f0;">
            Taigon Investments &bull; Arusha, Tanzania &bull; +255 740 610 143 &bull; info@taigoninvestment.co.tz
        </div>
    </div>
</body>
</html>
