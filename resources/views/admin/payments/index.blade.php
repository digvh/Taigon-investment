@extends('layouts.app')

@section('title', 'Payments Management - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-money-check-alt" style="color:var(--emerald-bright);"></i> Tanzania Payments &amp; Refunds</h1>
            <p style="color:var(--text-light);">Monitor Mobile Money, Bank Transfer, Card, and Cash on Delivery transactions and verify or refund settlements</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap:1rem; margin-bottom:1.5rem;">
        <div class="card">
            <div class="card-body">
                <div style="font-size:0.8rem; color:var(--text-light);">Verified Paid Total</div>
                <div style="font-size:1.4rem; font-weight:800; color:#6ee7b7; margin-top:0.35rem;">TShs {{ number_format($summary['paid_total'], 0) }}</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div style="font-size:0.8rem; color:var(--text-light);">Pending Verification</div>
                <div style="font-size:1.4rem; font-weight:800; color:#fcd34d; margin-top:0.35rem;">{{ $summary['pending_count'] }}</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div style="font-size:0.8rem; color:var(--text-light);">Failed Payments</div>
                <div style="font-size:1.4rem; font-weight:800; color:#fca5a5; margin-top:0.35rem;">{{ $summary['failed_count'] }}</div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div style="font-size:0.8rem; color:var(--text-light);">Refunded Total</div>
                <div style="font-size:1.4rem; font-weight:800; color:#e9d5ff; margin-top:0.35rem;">TShs {{ number_format($summary['refunded_total'], 0) }}</div>
            </div>
        </div>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.75rem; margin-bottom:1.25rem;">
        <div style="display:flex; gap:0.45rem; flex-wrap:wrap;">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'paid' => 'Paid', 'failed' => 'Failed', 'refund_pending' => 'Refund Pending', 'refunded' => 'Refunded'] as $statusKey => $statusLabel)
                <a href="{{ route('admin.payments.index', array_merge(request()->except('page'), ['status' => $statusKey])) }}"
                   class="nav-link {{ request('status', 'all') === $statusKey ? 'active' : '' }}"
                   style="border:1px solid rgba(255,255,255,0.12);">{{ $statusLabel }}</a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('admin.payments.index') }}" style="display:flex; gap:0.5rem;">
            <input type="hidden" name="status" value="{{ request('status', 'all') }}">
            <select name="provider" class="form-control" onchange="this.form.submit()" style="min-width:210px;">
                <option value="all">All Methods</option>
                @foreach(\App\Models\Payment::METHODS as $methodKey => $methodLabel)
                    <option value="{{ $methodKey }}" {{ request('provider') === $methodKey ? 'selected' : '' }}>{{ $methodLabel }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Order / Customer</th>
                        <th>Method</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Manage</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>
                                <strong>{{ $payment->transaction_reference }}</strong>
                                @if($payment->provider_reference)
                                    <div style="font-size:0.76rem; color:var(--text-light);">Provider: {{ $payment->provider_reference }}</div>
                                @endif
                                <div style="font-size:0.75rem; color:var(--text-light);">{{ $payment->created_at->format('M d, Y H:i') }}</div>
                            </td>
                            <td>
                                <strong>#{{ $payment->order->tracking_id ?? $payment->order_id }}</strong>
                                <div style="font-size:0.78rem; color:var(--text-light);">{{ $payment->user->full_name ?? ($payment->order->first_name ?? 'Customer') }}</div>
                                @if($payment->payer_phone)
                                    <div style="font-size:0.75rem; color:var(--text-light);">{{ $payment->payer_phone }}</div>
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
                                <strong>{{ ucwords(str_replace('_', ' ', $payment->status)) }}</strong>
                                @if($payment->failure_reason)
                                    <div style="font-size:0.75rem; color:#fca5a5;">{{ $payment->failure_reason }}</div>
                                @endif
                                @if($payment->refund_status)
                                    <div style="font-size:0.75rem; color:#e9d5ff;">Refund: {{ $payment->currency }} {{ number_format($payment->refunded_amount ?? 0, 0) }}</div>
                                @endif
                            </td>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:0.45rem; min-width:210px;">
                                    @if(!$payment->isPaid() && !in_array($payment->status, ['refund_pending', 'refunded'], true))
                                        <form action="{{ route('admin.payments.confirm', $payment) }}" method="POST" style="display:flex; gap:0.35rem;">
                                            @csrf
                                            <input type="text" name="provider_reference" placeholder="Provider Ref (optional)" class="form-control" style="padding:0.35rem 0.55rem; font-size:0.78rem;">
                                            <button type="submit" class="btn-primary" style="padding:0.35rem 0.65rem; font-size:0.75rem; white-space:nowrap;">Confirm</button>
                                        </form>
                                        @if($payment->status !== 'failed')
                                            <form action="{{ route('admin.payments.fail', $payment) }}" method="POST" style="display:flex; gap:0.35rem;">
                                                @csrf
                                                <input type="text" name="failure_reason" placeholder="Failure reason" class="form-control" style="padding:0.35rem 0.55rem; font-size:0.78rem;">
                                                <button type="submit" class="btn-secondary" style="padding:0.35rem 0.65rem; font-size:0.75rem; border-color:rgba(239,68,68,0.45); color:#fca5a5; white-space:nowrap;">Fail</button>
                                            </form>
                                        @endif
                                    @endif

                                    @if($payment->isPaid() || $payment->status === 'refund_pending')
                                        <form action="{{ route('admin.payments.refund', $payment) }}" method="POST" style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                                            @csrf
                                            <select name="refund_status" class="form-control" style="padding:0.3rem 0.45rem; font-size:0.76rem; width:auto;">
                                                <option value="refund_pending" {{ $payment->status === 'refund_pending' ? 'selected' : '' }}>Refund Pending</option>
                                                <option value="refunded">Refunded</option>
                                            </select>
                                            <input type="number" step="0.01" name="refunded_amount" value="{{ $payment->amount }}" class="form-control" style="padding:0.3rem 0.45rem; font-size:0.76rem; width:95px;">
                                            <button type="submit" class="btn-secondary" style="padding:0.3rem 0.6rem; font-size:0.75rem;">Update</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--text-light); padding:2rem 0;">No payment transactions match your filters.</td>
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
