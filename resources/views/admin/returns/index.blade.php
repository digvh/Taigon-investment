@extends('layouts.app')

@section('title', 'Returns & Refunds - Admin')

@section('content')
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;"><i class="fas fa-undo-alt" style="color:var(--emerald-bright);"></i> Returns &amp; Refund Requests</h1>
            <p style="color:var(--text-light);">Review customer return requests, approve inspections/restocking, and settle payment refunds</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
    </div>

    <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-bottom:1.25rem;">
        @foreach(['all' => 'All', 'requested' => 'Requested', 'approved' => 'Approved', 'items_received' => 'Items Received', 'refunded' => 'Refunded', 'rejected' => 'Rejected'] as $key => $label)
            <a href="{{ route('admin.returns.index', ['status' => $key]) }}"
               class="nav-link {{ request('status', 'all') === $key ? 'active' : '' }}"
               style="border:1px solid rgba(255,255,255,0.12);">
                {{ $label }} ({{ $counts[$key] ?? 0 }})
            </a>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Return #</th>
                        <th>Order / Customer</th>
                        <th>Reason &amp; Resolution</th>
                        <th>Requested</th>
                        <th>Status</th>
                        <th>Process</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($returns as $ret)
                        <tr>
                            <td>
                                <strong>{{ $ret->return_number }}</strong>
                                <div style="font-size:0.75rem; color:var(--text-light);">{{ $ret->created_at->format('M d, Y H:i') }}</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.orders.show', $ret->order_id) }}" style="color:var(--emerald-bright); font-weight:600;">
                                    #{{ $ret->order->tracking_id ?? $ret->order_id }}
                                </a>
                                <div style="font-size:0.78rem; color:var(--text-light);">{{ $ret->user->full_name ?? $ret->user->username ?? 'Customer' }}</div>
                            </td>
                            <td>
                                <strong>{{ ucfirst($ret->resolution_type) }}</strong>: {{ $ret->reason }}
                                @if($ret->customer_notes)
                                    <div style="font-size:0.78rem; color:var(--text-light);">{{ $ret->customer_notes }}</div>
                                @endif
                            </td>
                            <td>TShs {{ number_format($ret->requested_amount, 0) }}</td>
                            <td>
                                <strong>{{ \App\Models\OrderReturn::STATUSES[$ret->status] ?? ucfirst($ret->status) }}</strong>
                                @if($ret->approved_refund_amount !== null)
                                    <div style="font-size:0.75rem; color:#6ee7b7;">Approved: TShs {{ number_format($ret->approved_refund_amount, 0) }}</div>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.returns.update', $ret) }}" method="POST" style="display:grid; gap:0.35rem; min-width:220px;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-control" style="padding:0.35rem 0.5rem; font-size:0.78rem;">
                                        @foreach(\App\Models\OrderReturn::STATUSES as $stKey => $stLabel)
                                            <option value="{{ $stKey }}" {{ $ret->status === $stKey ? 'selected' : '' }}>{{ $stLabel }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" step="0.01" min="0" name="approved_refund_amount" value="{{ $ret->approved_refund_amount ?? $ret->requested_amount }}" placeholder="Approved amount" class="form-control" style="padding:0.35rem 0.5rem; font-size:0.78rem;">
                                    <input type="text" name="admin_notes" value="{{ $ret->admin_notes }}" placeholder="Admin review note" class="form-control" style="padding:0.35rem 0.5rem; font-size:0.78rem;">
                                    <label style="font-size:0.76rem; display:flex; align-items:center; gap:0.35rem;">
                                        <input type="checkbox" name="restock_items" value="1"> Restock order items
                                    </label>
                                    <button type="submit" class="btn-primary" style="padding:0.35rem 0.7rem; font-size:0.78rem; justify-content:center;">Update Return</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--text-light); padding:2rem 0;">No return requests found.</td>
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
