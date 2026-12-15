@extends('layouts.app')

@section('title', 'Privacy Policy - Taigon Investments')

@section('content')
<div class="glass-panel" style="max-width: 820px; margin: 2rem auto; padding: 2.25rem;">
    <h1 style="font-size: 2rem; font-weight: 800; margin-bottom: 0.75rem;">Privacy Policy</h1>
    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Last updated: {{ date('F d, Y') }}</p>

    <div style="line-height: 1.8; color: var(--text-mid); display: grid; gap: 1rem;">
        <p>Taigon Investments collects only the information necessary to process your orders, deliver IT hardware across Tanzania, and provide technical support.</p>
        <p>Your account credentials, delivery address, phone number, and order history are stored securely and are never sold or shared with unauthorized third parties.</p>
        <p>For privacy inquiries or data deletion requests, contact us at <a href="mailto:info@taigoninvestment.co.tz" style="color: var(--emerald-bright);">info@taigoninvestment.co.tz</a> or call +255 740 610 143.</p>
    </div>
</div>
@endsection
