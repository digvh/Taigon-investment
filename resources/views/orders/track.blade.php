@extends('layouts.app')

@section('title', 'Track Your Order - Taigon Investments')
@section('meta_description', 'Track your order status using your tracking ID and email')

@section('content')
<div class="track-page">
    <div class="track-header">
        <h1><i class="fas fa-truck"></i> Track Your Order</h1>
        <p>Enter your tracking ID and email to check your order status</p>
    </div>

    @if(isset($order))
        <!-- Order Found – Show Details -->
        <div class="order-details">
            <div class="order-status-card">
                <div class="status-header">
                    <span class="order-id">Order #{{ $order->id }}</span>
                    <span class="status-badge status-{{ strtolower($order->order_status) }}">
                        {{ $order->order_status }}
                    </span>
                </div>
                <div class="status-progress">
                    <div class="progress-steps">
                        <div class="step {{ in_array($order->order_status, ['Pending','Processing','Shipped','Delivered','Completed']) ? 'completed' : '' }}">
                            <span class="step-circle"><i class="fas fa-shopping-cart"></i></span>
                            <span class="step-label">Ordered</span>
                        </div>
                        <div class="step {{ in_array($order->order_status, ['Processing','Shipped','Delivered','Completed']) ? 'completed' : '' }}">
                            <span class="step-circle"><i class="fas fa-cogs"></i></span>
                            <span class="step-label">Processing</span>
                        </div>
                        <div class="step {{ in_array($order->order_status, ['Shipped','Delivered','Completed']) ? 'completed' : '' }}">
                            <span class="step-circle"><i class="fas fa-truck"></i></span>
                            <span class="step-label">Shipped</span>
                        </div>
                        <div class="step {{ in_array($order->order_status, ['Delivered','Completed']) ? 'completed' : '' }}">
                            <span class="step-circle"><i class="fas fa-home"></i></span>
                            <span class="step-label">Delivered</span>
                        </div>
                    </div>
                </div>
                <div class="order-info-grid">
                    <div class="info-item">
                        <span class="info-label">Tracking ID</span>
                        <span class="info-value">{{ $order->tracking_id }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Order Date</span>
                        <span class="info-value">{{ $order->created_at->format('M d, Y g:i A') }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Total Amount</span>
                        <span class="info-value">TShs {{ number_format($order->total_amount, 0) }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Customer</span>
                        <span class="info-value">{{ $order->first_name }} {{ $order->last_name }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $order->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone</span>
                        <span class="info-value">{{ $order->phone }}</span>
                    </div>
                    <div class="info-item full-width">
                        <span class="info-label">Delivery Address</span>
                        <span class="info-value">{{ $order->address }}, {{ $order->city }}, {{ $order->state }}</span>
                    </div>
                    @if($order->deliveryZone)
                        <div class="info-item">
                            <span class="info-label">Delivery Zone</span>
                            <span class="info-value">{{ $order->deliveryZone->name }} ({{ ($order->delivery_fee ?? 0) > 0 ? 'TShs ' . number_format($order->delivery_fee, 0) : 'Free' }})</span>
                        </div>
                    @endif
                    @if($order->estimated_delivery_date)
                        <div class="info-item">
                            <span class="info-label">Estimated Delivery</span>
                            <span class="info-value">{{ $order->estimated_delivery_date->format('D, M d, Y') }}</span>
                        </div>
                    @endif
                </div>

                @if($order->statusHistories && $order->statusHistories->count())
                    <div class="order-items" style="margin-top:1.25rem;">
                        <h3>Shipment History</h3>
                        <div class="items-table">
                            @foreach($order->statusHistories->sortByDesc('created_at') as $hist)
                                <div class="item-row">
                                    <span class="item-name"><strong>{{ $hist->new_status }}</strong>@if($hist->notes) &mdash; {{ $hist->notes }}@endif</span>
                                    <span class="item-qty">{{ ($hist->changed_at ?? $hist->created_at)->format('M d, Y H:i') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($order->items->count() > 0)
                    <div class="order-items">
                        <h3>Order Items</h3>
                        <div class="items-table">
                            @foreach($order->items as $item)
                                <div class="item-row">
                                    <span class="item-name">{{ $item->product_name ?? 'Product #' . $item->product_id }}</span>
                                    <span class="item-qty">× {{ $item->quantity }}</span>
                                    <span class="item-price">TShs {{ number_format($item->price * $item->quantity, 0) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="track-actions">
                    <a href="{{ route('home') }}" class="btn-secondary">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <a href="{{ route('orders.track') }}" class="btn-primary">
                        <i class="fas fa-search"></i> Track Another Order
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Tracking Form -->
        <div class="track-form-card">
            <div class="track-form">
                <form method="POST" action="{{ route('orders.track') }}">
                    @csrf
                    <div class="form-group">
                        <label for="tracking_id">Tracking ID *</label>
                        <div class="input-group">
                            <i class="fas fa-qrcode"></i>
                            <input type="text" name="tracking_id" id="tracking_id" 
                                   placeholder="e.g., TGN-XXXXXXXX" required autofocus>
                        </div>
                        <small class="help-text">Found in your order confirmation email</small>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" id="email" 
                                   placeholder="Email used when placing order" required>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary btn-block">
                        <i class="fas fa-search"></i> Track Order
                    </button>
                </form>

                <div class="track-info">
                    <p><i class="fas fa-info-circle"></i> Don't have a tracking ID? <a href="{{ route('contact') }}">Contact us</a> for assistance.</p>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    .track-page {
        padding: 1rem 0 3rem;
        max-width: 800px;
        margin: 0 auto;
    }

    .track-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .track-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .track-header p {
        color: var(--text-mid);
        font-size: 0.95rem;
    }

    /* ============================================================
       TRACKING FORM
       ============================================================ */
    .track-form-card {
        background: var(--glass-bg);
        backdrop-filter: blur(18px);
        border-radius: var(--radius-xl);
        border: 1px solid var(--glass-border);
        padding: 2rem;
        box-shadow: var(--shadow-glass);
    }

    .track-form .form-group {
        margin-bottom: 1.25rem;
    }

    .track-form label {
        display: block;
        font-weight: 500;
        font-size: 0.85rem;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    .track-form .input-group {
        position: relative;
    }

    .track-form .input-group i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        font-size: 1rem;
    }

    .track-form .input-group input {
        width: 100%;
        padding: 0.85rem 1rem 0.85rem 2.8rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: 14px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .track-form .input-group input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }

    .help-text {
        display: block;
        font-size: 0.75rem;
        color: var(--text-light);
        margin-top: 0.25rem;
    }

    .btn-block {
        width: 100%;
        justify-content: center;
        padding: 0.85rem;
        font-size: 1rem;
    }

    .track-info {
        text-align: center;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border);
        font-size: 0.85rem;
        color: var(--text-mid);
    }

    .track-info a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 500;
    }

    .track-info a:hover {
        text-decoration: underline;
    }

    /* ============================================================
       ORDER DETAILS
       ============================================================ */
    .order-details {
        margin-top: 1rem;
    }

    .order-status-card {
        background: var(--glass-bg);
        backdrop-filter: blur(18px);
        border-radius: var(--radius-xl);
        border: 1px solid var(--glass-border);
        padding: 2rem;
        box-shadow: var(--shadow-glass);
    }

    .status-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border);
        margin-bottom: 1.5rem;
    }

    .order-id {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--text-dark);
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.35rem 1rem;
        border-radius: 2rem;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .status-pending { background: #fef3c7; color: #d97706; }
    .status-processing { background: #dbeafe; color: #2563eb; }
    .status-shipped { background: #e0e7ff; color: #4f46e5; }
    .status-delivered { background: #d1fae5; color: #059669; }
    .status-completed { background: #a7f3d0; color: #047857; }
    .status-cancelled { background: #fee2e2; color: #dc2626; }

    .status-progress {
        margin-bottom: 1.5rem;
        padding: 1rem 0;
        border-bottom: 1px solid var(--border);
    }

    .progress-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 500px;
        margin: 0 auto;
        position: relative;
    }

    .progress-steps::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 10%;
        right: 10%;
        height: 2px;
        background: var(--border);
        z-index: 0;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        background: var(--surface-muted);
        border: 2px solid var(--border);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-light);
        font-size: 1rem;
        transition: all 0.3s;
        margin-bottom: 0.25rem;
    }

    .step.completed .step-circle {
        background: var(--success);
        border-color: var(--success);
        color: white;
    }

    .step-label {
        font-size: 0.65rem;
        color: var(--text-mid);
        text-align: center;
        font-weight: 500;
    }

    .step.completed .step-label {
        color: var(--success);
        font-weight: 600;
    }

    .order-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border);
    }

    .order-info-grid .full-width {
        grid-column: span 2;
    }

    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }

    .info-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        color: var(--text-light);
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .info-value {
        font-size: 0.95rem;
        color: var(--text-dark);
        font-weight: 500;
    }

    .order-items h3 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: var(--text-dark);
    }

    .items-table {
        background: var(--surface-muted);
        border-radius: var(--radius-md);
        padding: 0.75rem 1rem;
    }

    .item-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        border-bottom: 1px solid var(--border);
    }

    .item-row:last-child {
        border-bottom: none;
    }

    .item-name {
        flex: 1;
        font-weight: 500;
        color: var(--text-dark);
    }

    .item-qty {
        color: var(--text-mid);
        margin: 0 1rem;
    }

    .item-price {
        font-weight: 600;
        color: var(--primary-dark);
    }

    .track-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border);
        flex-wrap: wrap;
    }

    .track-actions a {
        flex: 1;
        justify-content: center;
        min-width: 150px;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 768px) {
        .track-page {
            padding: 0 0.5rem;
        }

        .track-form-card {
            padding: 1.5rem;
        }

        .order-status-card {
            padding: 1.5rem;
        }

        .order-info-grid {
            grid-template-columns: 1fr;
        }

        .order-info-grid .full-width {
            grid-column: span 1;
        }

        .status-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .progress-steps {
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }

        .progress-steps::before {
            display: none;
        }

        .step {
            flex: none;
            width: calc(50% - 0.5rem);
            flex-direction: row;
            gap: 0.75rem;
            justify-content: flex-start;
        }

        .step-circle {
            width: 30px;
            height: 30px;
            font-size: 0.8rem;
            margin-bottom: 0;
        }

        .step-label {
            font-size: 0.7rem;
        }

        .track-actions {
            flex-direction: column;
        }

        .track-actions a {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .track-form-card {
            padding: 1rem;
        }

        .order-status-card {
            padding: 1rem;
        }

        .item-row {
            flex-wrap: wrap;
            gap: 0.25rem;
        }

        .item-name {
            flex: 1 1 100%;
        }
    }
</style>
@endsection