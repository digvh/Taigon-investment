@extends('layouts.app')

@section('title', 'Payment ' . $payment->transaction_reference . ' - Taigon Investments')

@section('content')
<div style="padding: 1rem 0; max-width: 960px; margin: 0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.75rem; font-weight:800;">
                <i class="fas fa-receipt" style="color:var(--emerald-bright);"></i> {{ $payment->transaction_reference }}
            </h1>
            <p style="color:var(--text-light);">
                Order
                @if($payment->order)
                    <a href="{{ route('customer.orders.show', $payment->order_id) }}" style="color:var(--emerald-bright); font-weight:600;">#{{ $payment->order->tracking_id }}</a>
                @endif
                &bull; Initiated {{ $payment->created_at->format('M d, Y H:i') }}
            </p>
        </div>
        <div style="display:flex; gap:0.65rem; flex-wrap:wrap;">
            <a href="{{ route('customer.payments.index') }}" class="btn-secondary">All Payments</a>
            @if($payment->isPaid() || $payment->status === 'refunded')
                <a href="{{ route('customer.payments.receipt', $payment) }}" class="btn-primary">
                    <i class="fas fa-file-invoice"></i> View Receipt
                </a>
                <a href="{{ route('customer.payments.receipt', ['payment' => $payment->id, 'download' => 1]) }}" class="btn-secondary">
                    <i class="fas fa-download"></i> Download
                </a>
            @endif
        </div>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.05rem; font-weight:700; margin-bottom:1rem; color:var(--emerald-bright);">Transaction Summary</h2>
                <div style="display:grid; gap:0.65rem; font-size:0.92rem;">
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-light);">Status</span>
                        <strong style="color:{{ $payment->isPaid() ? '#6ee7b7' : ($payment->status === 'failed' ? '#fca5a5' : '#fcd34d') }};">
                            {{ ucwords(str_replace('_', ' ', $payment->status)) }}
                        </strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-light);">Amount</span>
                        <strong>{{ $payment->currency }} {{ number_format($payment->amount, 0) }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between;">
                        <span style="color:var(--text-light);">Payment Method</span>
                        <strong>{{ $payment->method_label }}</strong>
                    </div>
                    @if($payment->channel_label)
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-light);">Mobile Channel</span>
                            <strong>{{ $payment->channel_label }}</strong>
                        </div>
                    @endif
                    @if($payment->payer_phone)
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-light);">Payer Phone</span>
                            <strong>{{ $payment->payer_phone }}</strong>
                        </div>
                    @endif
                    @if($payment->provider_reference)
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-light);">Provider Ref</span>
                            <strong>{{ $payment->provider_reference }}</strong>
                        </div>
                    @endif
                    @if($payment->paid_at)
                        <div style="display:flex; justify-content:space-between;">
                            <span style="color:var(--text-light);">Verified At</span>
                            <strong>{{ $payment->paid_at->format('M d, Y H:i') }}</strong>
                        </div>
                    @endif
                    @if($payment->failure_reason)
                        <div style="margin-top:0.5rem; padding:0.75rem; border-radius:0.6rem; background:rgba(239,68,68,0.14); border:1px solid rgba(239,68,68,0.3); color:#fecaca;">
                            <strong>Failure Note:</strong> {{ $payment->failure_reason }}
                        </div>
                    @endif
                    @if($payment->refund_status)
                        <div style="margin-top:0.5rem; padding:0.75rem; border-radius:0.6rem; background:rgba(168,85,247,0.14); border:1px solid rgba(168,85,247,0.3); color:#e9d5ff;">
                            <strong>Refund ({{ ucwords(str_replace('_', ' ', $payment->refund_status)) }}):</strong>
                            {{ $payment->currency }} {{ number_format($payment->refunded_amount ?? $payment->amount, 0) }}
                            @if($payment->refund_reason)
                                <div style="font-size:0.82rem; margin-top:0.25rem;">Reason: {{ $payment->refund_reason }}</div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h2 style="font-size:1.05rem; font-weight:700; margin-bottom:1rem; color:var(--emerald-bright);">Payment Instructions &amp; Verification</h2>

                @if($payment->isPaid())
                    <p style="color:#a7f3d0; line-height:1.6;">
                        <i class="fas fa-check-circle"></i> This payment has been verified on the server. You can view or download your official receipt anytime.
                    </p>
                @elseif($payment->provider === \App\Models\Payment::METHOD_BANK_TRANSFER)
                    <p style="color:var(--text-light); margin-bottom:0.85rem; line-height:1.55;">
                        Complete your bank transfer and quote reference <strong>{{ $payment->transaction_reference }}</strong>. Orders are confirmed after server/bank verification.
                    </p>
                    <div style="background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.12); border-radius:0.75rem; padding:0.9rem; font-size:0.88rem; line-height:1.7;">
                        @if(!empty($bankDetails['bank_name']) && !empty($bankDetails['account_number']))
                            <div><strong>Bank:</strong> {{ $bankDetails['bank_name'] }} ({{ $bankDetails['branch'] ?? 'Arusha' }})</div>
                            <div><strong>Account Name:</strong> {{ $bankDetails['account_name'] ?? 'Taigon Investments' }}</div>
                            <div><strong>Account Number:</strong> {{ $bankDetails['account_number'] }}</div>
                        @else
                            <div style="color:#fcd34d;">Bank account details have not been configured in environment settings yet. Please contact Taigon Investments Arusha (+255 740 610 143) before transferring funds.</div>
                        @endif
                    </div>
                @elseif($payment->provider === \App\Models\Payment::METHOD_COD)
                    <p style="color:var(--text-light); line-height:1.6;">
                        You selected <strong>Cash on Delivery</strong>. Please prepare <strong>{{ $payment->currency }} {{ number_format($payment->amount, 0) }}</strong> upon delivery or collection in Arusha. Payment will be marked paid after collection confirmation.
                    </p>
                @else
                    @if(!$gatewayConfigured)
                        <div style="padding:0.85rem; border-radius:0.75rem; background:rgba(245,158,11,0.14); border:1px solid rgba(245,158,11,0.35); color:#fde68a; font-size:0.88rem; line-height:1.55; margin-bottom:1rem;">
                            <strong>Gateway Pending Configuration:</strong> Automated Tanzania mobile-money / card API credentials (AzamPay, Selcom, or Pesapal) are not configured on this server yet. Your order will only be marked paid after real server-side gateway or signed webhook verification.
                        </div>
                    @else
                        <p style="color:var(--text-light); font-size:0.9rem; margin-bottom:1rem; line-height:1.55;">
                            Complete the prompt on your device ({{ $payment->payer_phone ?? 'registered phone' }}) using reference <strong>{{ $payment->transaction_reference }}</strong>, then verify status below.
                        </p>
                    @endif

                    <form action="{{ route('customer.payments.verify', $payment) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-primary" style="width:100%; justify-content:center;">
                            <i class="fas fa-sync-alt"></i> Check Server Verification Status
                        </button>
                    </form>
                @endif

                @if($payment->canRetry() && $payment->order)
                    <hr style="border:none; border-top:1px solid rgba(255,255,255,0.1); margin:1.15rem 0;">
                    <form action="{{ route('customer.payments.initiate', $payment->order_id) }}" method="POST" style="display:grid; gap:0.75rem;">
                        @csrf
                        <strong style="font-size:0.88rem;">Switch Method or Re-initiate Payment</strong>
                        <select name="payment_method" class="form-control">
                            @foreach(\App\Models\Payment::METHODS as $key => $label)
                                <option value="{{ $key }}" {{ $payment->provider === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        <select name="payment_channel" class="form-control">
                            <option value="">Select Mobile Money Channel (if Mobile Money)</option>
                            @foreach(\App\Models\Payment::MOBILE_CHANNELS as $chKey => $chLabel)
                                <option value="{{ $chKey }}" {{ $payment->channel === $chKey ? 'selected' : '' }}>{{ $chLabel }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="payer_phone" value="{{ old('payer_phone', $payment->payer_phone) }}" placeholder="Payer Phone (e.g. 2557XXXXXXXX)" class="form-control">
                        <button type="submit" class="btn-secondary" style="justify-content:center;">
                            <i class="fas fa-redo"></i> Generate New Payment Reference
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
