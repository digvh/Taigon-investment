@extends('layouts.app')

@section('title', 'Payment History - Taigon Investments')

@section('content')
<div style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-wallet" style="color:var(--emerald-bright);"></i> Payment History</h1>
            <p style="color:var(--text-light);">Track transaction references, verification status, and download payment receipts</p>
        </div>
        <a href="{{ route('customer.orders.index') }}" class="btn-secondary">
            <i class="fas fa-box"></i> My Orders
        </a>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Transaction Ref</th>
                        <th>Order</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        @php
                            $badgeColors = [
                                'paid' => 'background:rgba(16,185,129,0.2); color:#6ee7b7; border:1px solid rgba(16,185,129,0.4);',
                                'pending' => 'background:rgba(245,158,11,0.2); color:#fcd34d; border:1px solid rgba(245,158,11,0.4);',
                                'processing' => 'background:rgba(56,189,248,0.2); color:#bae6fd; border:1px solid rgba(56,189,248,0.4);',
                                'failed' => 'background:rgba(239,68,68,0.2); color:#fca5a5; border:1px solid rgba(239,68,68,0.4);',
                                'refund_pending' => 'background:rgba(168,85,247,0.2); color:#e9d5ff; border:1px solid rgba(168,85,247,0.4);',
                                'refunded' => 'background:rgba(148,163,184,0.2); color:#e2e8f0; border:1px solid rgba(148,163,184,0.4);',
                            ];
                            $badgeStyle = $badgeColors[$payment->status] ?? 'background:rgba(255,255,255,0.1); color:#fff;';
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $payment->transaction_reference }}</strong>
                                @if($payment->provider_reference)
                                    <div style="font-size:0.75rem; color:var(--text-light);">Provider Ref: {{ $payment->provider_reference }}</div>
                                @endif
                            </td>
                            <td>
                                @if($payment->order)
                                    <a href="{{ route('customer.orders.show', $payment->order_id) }}" style="color:var(--emerald-bright); font-weight:600;">
                                        #{{ $payment->order->tracking_id }}
                                    </a>
                                @else
                                    <span>Order #{{ $payment->order_id }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $payment->method_label }}
                                @if($payment->channel_label)
                                    <div style="font-size:0.76rem; color:var(--text-light);">{{ $payment->channel_label }}</div>
                                @endif
                            </td>
                            <td><strong>{{ $payment->currency }} {{ number_format($payment->amount, 0) }}</strong></td>
                            <td>
                                <span style="display:inline-block; padding:0.2rem 0.65rem; border-radius:999px; font-size:0.76rem; font-weight:700; {{ $badgeStyle }}">
                                    {{ ucwords(str_replace('_', ' ', $payment->status)) }}
                                </span>
                            </td>
                            <td style="font-size:0.85rem; color:var(--text-light);">
                                {{ ($payment->paid_at ?? $payment->created_at)->format('M d, Y H:i') }}
                            </td>
                            <td style="display:flex; gap:0.45rem; flex-wrap:wrap;">
                                <a href="{{ route('customer.payments.show', $payment) }}" class="btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.78rem;">
                                    Details
                                </a>
                                @if($payment->isPaid() || $payment->status === 'refunded')
                                    <a href="{{ route('customer.payments.receipt', $payment) }}" class="btn-primary" style="padding:0.35rem 0.75rem; font-size:0.78rem;">
                                        Receipt
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; color:var(--text-light); padding:2.5rem 0;">
                                No payment records found yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div style="margin-top:1.25rem;">
                {{ $payments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
