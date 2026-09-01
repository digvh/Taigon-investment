@extends('layouts.app')

@section('title', 'Terms & Conditions - Taigon Investments')

@section('content')
<div style="max-width: 800px; margin: 2rem auto; padding: 2rem; background: white; border-radius: 24px; box-shadow: var(--shadow-lg); border: 1px solid var(--border);">
    <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--text-dark);">Terms & Conditions</h1>
    <p style="color: var(--text-mid); margin-bottom: 1rem;"><strong>Last updated:</strong> {{ date('F d, Y') }}</p>

    <div style="line-height: 1.8; color: var(--text-dark);">
        <h2 style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--primary-dark);">1. Acceptance of Terms</h2>
        <p>By registering and using Taigon Investments, you agree to these terms and conditions. If you do not agree, please do not register.</p>

        <h2 style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--primary-dark);">2. User Accounts</h2>
        <p>You are responsible for maintaining the confidentiality of your username and password. You agree to notify us immediately of any unauthorized use.</p>

        <h2 style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--primary-dark);">3. Orders and Payments</h2>
        <p>All orders are subject to availability. We reserve the right to refuse or cancel any order for any reason.</p>

        <h2 style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--primary-dark);">4. Delivery</h2>
        <p>We strive to deliver within the estimated time. However, we are not liable for delays beyond our control.</p>

        <h2 style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--primary-dark);">5. Returns & Refunds</h2>
        <p>Defective products can be returned within 7 days of delivery. Please contact us for assistance.</p>

        <h2 style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--primary-dark);">6. Privacy</h2>
        <p>Your personal information is used only for order processing and communication. We do not share your data with third parties.</p>

        <h2 style="font-size: 1.2rem; margin-top: 1.5rem; color: var(--primary-dark);">7. Contact</h2>
        <p>For any questions, reach us at <a href="mailto:info@taigoninvestment.co.tz" style="color: var(--primary);">info@taigoninvestment.co.tz</a> or call +255 740 610 143.</p>
    </div>

    <div style="margin-top: 2rem; padding-top: 1rem; border-top: 1px solid var(--border); text-align: center;">
        <a href="{{ route('register') }}" class="btn-primary">Back to Registration</a>
    </div>
</div>
@endsection
