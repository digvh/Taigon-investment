@extends('layouts.app')

@section('title', 'My Returns & Refunds - Taigon Investments')

@section('content')
<div style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-undo-alt" style="color:var(--emerald-bright);"></i> My Returns &amp; Refunds</h1>
            <p style="color:var(--text-light);">Track return approvals, inspection updates, and processed refunds</p>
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
                        <th>Return #</th>
                        <th>Order</th>
                        <th>Type &amp; Reason</th>
                        <th>Requested</th>
                        <th>Status</th>
                        <th>Admin Notes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $ret)
                        <tr>
                            <td>
                                <strong>{{ $ret->return_number }}</strong>
                                <div style="font-size:0.75rem; color:var(--text-light);">{{ $ret->created_at->format('M d, Y') }}</div>
                            </td>
                            <td>
                                @if($ret->order)
                                    <a href="{{ route('customer.orders.show', $ret->order_id) }}" style="color:var(--emerald-bright); font-weight:600;">
                                        #{{ $ret->order->tracking_id }}
                                    </a>
                                @endif
                            </td>
                            <td>
                                <strong>{{ ucfirst($ret->resolution_type) }}</strong> &mdash; {{ $ret->reason }}
                            </td>
                            <td>TShs {{ number_format($ret->requested_amount, 0) }}</td>
                            <td>
                                <strong style="color:var(--emerald-bright);">{{ \App\Models\OrderReturn::STATUSES[$ret->status] ?? ucfirst($ret->status) }}</strong>
                                @if($ret->approved_refund_amount !== null)
                                    <div style="font-size:0.76rem; color:var(--text-light);">Approved: TShs {{ number_format($ret->approved_refund_amount, 0) }}</div>
                                @endif
                            </td>
                            <td style="font-size:0.85rem; color:var(--text-light);">{{ $ret->admin_notes ?: 'Awaiting review' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--text-light); padding:2.5rem 0;">
                                You have not submitted any return or refund requests. Open any delivered order to request a return.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:1.25rem;">
                {{ $returns->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
