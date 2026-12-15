@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - Admin')

@section('content')
<div class="order-detail">
    <div class="page-header">
        <div>
            <h1>Order #{{ $order->id }}</h1>
            <p>View and manage order details</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin.orders.index') }}" class="btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>

    <div class="order-grid">
        <!-- Order Information -->
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-info-circle"></i> Order Information</span>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Order ID</label>
                        <span>#{{ $order->id }}</span>
                    </div>
                    <div class="info-item">
                        <label>Tracking ID</label>
                        <span><strong>{{ $order->tracking_id }}</strong></span>
                    </div>
                    <div class="info-item">
                        <label>Order Date</label>
                        <span>{{ $order->created_at->format('M j, Y g:i A') }}</span>
                    </div>
                    <div class="info-item">
                        <label>Status</label>
                        <span class="status-badge status-{{ strtolower($order->order_status) }}">
                            {{ $order->order_status }}
                        </span>
                    </div>
                    <div class="info-item">
                        <label>Total Amount</label>
                        <span class="total-amount">TShs {{ number_format($order->total_amount, 0) }} (Fee: TShs {{ number_format($order->delivery_fee ?? 0, 0) }})</span>
                    </div>
                    <div class="info-item">
                        <label>Payment</label>
                        <span>{{ \App\Models\Payment::METHODS[$order->payment_method] ?? ucwords(str_replace('_', ' ', $order->payment_method ?? 'cash_on_delivery')) }} ({{ ucwords(str_replace('_', ' ', $order->payment_status ?? 'pending')) }})</span>
                    </div>
                    <div class="info-item">
                        <label>Delivery Zone &amp; ETA</label>
                        <span>
                            {{ $order->deliveryZone->name ?? 'Standard' }}
                            @if($order->estimated_delivery_date)
                                &bull; Est: {{ $order->estimated_delivery_date->format('M j, Y') }}
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-user"></i> Customer Information</span>
            </div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-item">
                        <label>Name</label>
                        <span>{{ $order->first_name }} {{ $order->last_name }}</span>
                    </div>
                    <div class="info-item">
                        <label>Email</label>
                        <span><a href="mailto:{{ $order->email }}">{{ $order->email }}</a></span>
                    </div>
                    <div class="info-item">
                        <label>Phone</label>
                        <span>{{ $order->phone }}</span>
                    </div>
                    <div class="info-item">
                        <label>Address</label>
                        <span>{{ $order->address }}, {{ $order->city }}, {{ $order->state }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-list"></i> Order Items</span>
        </div>
        <div class="card-body table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <a href="{{ route('admin.products.edit', $item->product) }}">
                                    {{ $item->product->name ?? 'Product #' . $item->product_id }}
                                </a>
                            </td>
                            <td>{{ $item->quantity }}</td>
                            <td>TShs {{ number_format($item->price, 0) }}</td>
                            <td>TShs {{ number_format($item->quantity * $item->price, 0) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total</strong></td>
                        <td><strong>TShs {{ number_format($order->total_amount, 0) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Status Update -->
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-edit"></i> Update Status</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="status-form">
                @csrf
                @method('PUT')
                <div class="form-row">
                    <div class="form-group">
                        <label>New Status</label>
                        <select name="status" required>
                            <option value="Pending" {{ $order->order_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Processing" {{ $order->order_status == 'Processing' ? 'selected' : '' }}>Processing</option>
                            <option value="Shipped" {{ $order->order_status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="Delivered" {{ $order->order_status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="Completed" {{ $order->order_status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ $order->order_status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Notes (optional)</label>
                        <input type="text" name="notes" placeholder="Add notes about this status change...">
                    </div>
                    <div class="form-group checkbox-group">
                        <label>
                            <input type="checkbox" name="send_notification" value="1" checked>
                            Send email notification to customer
                        </label>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn-primary">Update Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Courier Assignment -->
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-truck"></i> Courier Assignment</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.orders.assign-courier', $order) }}" method="POST" class="courier-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Current Courier</label>
                        <span>{{ $order->courier ? $order->courier->full_name : 'Not assigned' }}</span>
                    </div>
                    <div class="form-group">
                        <label>Assign Courier</label>
                        <select name="courier_id" required>
                            <option value="">Select Courier</option>
                            @foreach($couriers as $courier)
                                <option value="{{ $courier->id }}" {{ $order->courier_id == $courier->id ? 'selected' : '' }}>
                                    {{ $courier->full_name }} ({{ $courier->phone }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn-primary">Assign Courier</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Delivery Estimate & Proof of Delivery -->
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-calendar-check"></i> Delivery Estimate &amp; Proof of Delivery</span>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.orders.update-estimate', $order) }}" method="POST" class="courier-form" style="margin-bottom:1rem;">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label>Estimated Delivery Date</label>
                        <input type="date" name="estimated_delivery_date" value="{{ $order->estimated_delivery_date ? $order->estimated_delivery_date->format('Y-m-d') : now()->addWeekdays(2)->format('Y-m-d') }}" required>
                    </div>
                    @if(isset($deliveryZones))
                        <div class="form-group">
                            <label>Delivery Zone</label>
                            <select name="delivery_zone_id">
                                @foreach($deliveryZones as $zone)
                                    <option value="{{ $zone->id }}" {{ (int) $order->delivery_zone_id === (int) $zone->id ? 'selected' : '' }}>{{ $zone->name }} (TShs {{ number_format($zone->fee, 0) }})</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="form-group">
                        <button type="submit" class="btn-primary">Update ETA</button>
                    </div>
                </div>
            </form>
            @if($order->hasProofOfDelivery() || $order->isDeliveryConfirmed())
                <div style="padding:0.9rem; background:#ecfdf5; border:1px solid #a7f3d0; border-radius:8px; color:#065f46; font-size:0.9rem;">
                    <strong>Proof of Delivery:</strong>
                    @if($order->recipient_name) Recipient: {{ $order->recipient_name }}. @endif
                    @if($order->delivery_confirmed_at) Confirmed: {{ $order->delivery_confirmed_at->format('M j, Y H:i') }}. @endif
                    @if($order->proof_of_delivery_note) Note: {{ $order->proof_of_delivery_note }}. @endif
                    @if($order->proof_of_delivery_photo)
                        <a href="{{ asset($order->proof_of_delivery_photo) }}" target="_blank" style="text-decoration:underline; margin-left:0.5rem;">View POD Photo</a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Status History -->
    <div class="card">
        <div class="card-header">
            <span><i class="fas fa-history"></i> Status History</span>
        </div>
        <div class="card-body">
            <div class="timeline">
                @foreach($order->statusHistories->sortByDesc('created_at') as $history)
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <span class="timeline-status">
                                    {{ $history->old_status ? $history->old_status . ' → ' : '' }}
                                    <strong>{{ $history->new_status }}</strong>
                                </span>
                                <span class="timeline-date">{{ $history->created_at->format('M j, Y g:i A') }}</span>
                            </div>
                            @if($history->notes)
                                <p class="timeline-notes">{{ $history->notes }}</p>
                            @endif
                            <small class="timeline-user">By: {{ $history->changer->full_name ?? $history->changed_by }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
    .order-detail { padding: 1rem 0; }
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
    }
    .page-header h1 {
        font-size: 1.8rem; font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-header p { color: var(--text-mid); font-size: 0.95rem; }
    .order-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    .card-header {
        padding: 1rem 1.5rem;
        background: var(--surface-muted);
        border-bottom: 1px solid var(--border);
        font-weight: 600;
    }
    .card-body { padding: 1.5rem; }
    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    .info-item { display: flex; flex-direction: column; gap: 0.25rem; }
    .info-item label {
        font-size: 0.7rem; text-transform: uppercase;
        color: var(--text-light); font-weight: 600;
        letter-spacing: 0.5px;
    }
    .info-item span { font-size: 0.95rem; color: var(--text-dark); }
    .info-item .total-amount {
        font-size: 1.2rem; font-weight: 700;
        color: var(--emerald-bright);
    }
    .status-badge {
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem; font-size: 0.7rem; font-weight: 600;
    }
    .status-pending { background: #fef3c7; color: #d97706; }
    .status-processing { background: #dbeafe; color: #2563eb; }
    .status-shipped { background: #e0e7ff; color: #4f46e5; }
    .status-delivered { background: #d1fae5; color: #059669; }
    .status-completed { background: #a7f3d0; color: #047857; }
    .status-cancelled { background: #fee2e2; color: #dc2626; }
    .table-responsive { overflow-x: auto; }
    .data-table { width: 100%; border-collapse: collapse; }
    .data-table th, .data-table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid var(--border);
    }
    .data-table th {
        background: var(--surface-muted);
        font-weight: 600; font-size: 0.8rem;
        color: var(--text-mid);
    }
    .data-table tfoot td {
        font-weight: 600;
        border-top: 2px solid var(--border);
    }
    .text-right { text-align: right; }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr auto;
        gap: 1rem;
        align-items: end;
    }
    .form-group { display: flex; flex-direction: column; gap: 0.25rem; }
    .form-group label { font-weight: 500; font-size: 0.85rem; color: var(--text-dark); }
    .form-group input, .form-group select {
        padding: 0.6rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-md);
        font-size: 0.9rem;
    }
    .form-group input:focus, .form-group select:focus {
        outline: none; border-color: var(--primary);
    }
    .checkbox-group { flex-direction: row; align-items: center; gap: 0.5rem; }
    .checkbox-group label { font-weight: normal; font-size: 0.85rem; }
    .courier-form .form-row {
        grid-template-columns: 1fr 1fr auto;
    }
    .status-form .form-row {
        grid-template-columns: 1fr 1fr 0.5fr auto;
    }
    .timeline { position: relative; padding-left: 2rem; }
    .timeline::before {
        content: '';
        position: absolute;
        left: 7px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--border);
    }
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
    }
    .timeline-item:last-child { padding-bottom: 0; }
    .timeline-dot {
        position: absolute;
        left: -1.5rem;
        top: 4px;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: var(--primary);
        border: 2px solid white;
        box-shadow: 0 0 0 2px var(--primary);
    }
    .timeline-content {
        background: var(--surface-muted);
        padding: 0.75rem 1rem;
        border-radius: var(--radius-md);
    }
    .timeline-header {
        display: flex; justify-content: space-between;
        align-items: center; flex-wrap: wrap; gap: 0.5rem;
    }
    .timeline-status { font-weight: 500; }
    .timeline-date { font-size: 0.75rem; color: var(--text-light); }
    .timeline-notes { margin: 0.25rem 0 0; font-size: 0.85rem; color: var(--text-mid); }
    .timeline-user { font-size: 0.7rem; color: var(--text-light); }

    @media (max-width: 768px) {
        .order-grid { grid-template-columns: 1fr; }
        .info-grid { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
        .courier-form .form-row { grid-template-columns: 1fr; }
        .status-form .form-row { grid-template-columns: 1fr; }
        .timeline { padding-left: 1.5rem; }
        .timeline-dot { left: -1rem; }
    }
</style>
@endsection