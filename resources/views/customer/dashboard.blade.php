@extends('layouts.app')

@section('title', 'Customer Dashboard - Taigon Investments')

@section('content')
<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    .dashboard-header {
        font-size: 26px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .dashboard-header i { color: #2563eb; }
    .dashboard-grid {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 30px;
    }
    /* Sidebar */
    .quick-links-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        height: fit-content;
    }
    .quick-links-card h3 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 16px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
    }
    .quick-links-card ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .quick-links-card ul li {
        margin-bottom: 4px;
    }
    .quick-links-card ul li a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        color: #334155;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .quick-links-card ul li a:hover {
        background-color: #f1f5f9;
        color: #2563eb;
    }
    .quick-links-card ul li a i {
        width: 20px;
        text-align: center;
        color: #64748b;
    }
    .quick-links-card ul li a:hover i {
        color: #2563eb;
    }

    /* Main Content */
    .recent-orders-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid #e2e8f0;
        background-color: #f8fafc;
    }
    .card-header span {
        font-weight: 700;
        font-size: 16px;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-header span i { color: #2563eb; }
    .view-all {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
    }
    .view-all:hover { text-decoration: underline; }
    .recent-order-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 24px;
        border-bottom: 1px solid #f1f5f9;
    }
    .recent-order-item:last-child { border-bottom: none; }
    .recent-order-item .order-id {
        font-weight: 600;
        color: #1e293b;
    }
    .recent-order-item .order-date {
        font-size: 14px;
        color: #64748b;
    }
    .recent-order-item .order-total {
        font-weight: 600;
        color: #1e293b;
    }
    .empty-dashboard {
        padding: 40px 24px;
        text-align: center;
        color: #64748b;
    }
    .empty-dashboard i { font-size: 40px; color: #cbd5e1; margin-bottom: 12px; }

    @media (max-width: 768px) {
        .dashboard-grid { grid-template-columns: 1fr; }
        .quick-links-card ul li a { padding: 12px 12px; }
        .recent-order-item { flex-wrap: wrap; gap: 8px; }
    }
</style>

<div class="dashboard-container">
    <h1 class="dashboard-header">
        <i class="fas fa-tachometer-alt"></i> Customer Dashboard
    </h1>
    <p style="color: #64748b; margin-top: -20px; margin-bottom: 30px;">Welcome back, {{ Auth::user()->username ?? 'Customer' }}!</p>

    <div class="dashboard-grid">
        <!-- Quick Links -->
        <div class="quick-links-card">
            <h3><i class="fas fa-link"></i> Quick Links</h3>
            <ul>
                <li><a href="{{ route('customer.profile') }}"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="{{ route('customer.orders.index') }}"><i class="fas fa-list"></i> My Orders</a></li>
                <li><a href="{{ route('customer.returns.index') }}"><i class="fas fa-undo-alt"></i> Returns &amp; Refunds</a></li>
                <li><a href="{{ route('customer.payments.index') }}"><i class="fas fa-wallet"></i> Payments &amp; Receipts</a></li>
                <li><a href="{{ route('customer.quotations.index') }}"><i class="fas fa-file-invoice-dollar"></i> My Quotations</a></li>
                <li><a href="{{ route('customer.services.index') }}"><i class="fas fa-tools"></i> My Service Bookings</a></li>
                <li><a href="{{ route('customer.addresses.index') }}"><i class="fas fa-map-marker-alt"></i> Saved Addresses</a></li>
                <li><a href="{{ route('wishlist.index') }}"><i class="fas fa-heart"></i> Saved Wishlist</a></li>
                <li><a href="{{ route('cart.index') }}"><i class="fas fa-shopping-cart"></i> My Cart</a></li>
                <li><a href="{{ route('orders.track') }}"><i class="fas fa-truck"></i> Track Order</a></li>
            </ul>
        </div>

        <!-- Recent Orders -->
        <div class="recent-orders-card">
            <div class="card-header">
                <span><i class="fas fa-clock"></i> Recent Orders</span>
                <a href="{{ route('customer.orders.index') }}" class="view-all">View All →</a>
            </div>
            @php
                $recentOrders = \App\Models\Order::where('user_id', Auth::id())
                                    ->orderBy('created_at', 'desc')
                                    ->limit(5)
                                    ->get();
            @endphp

            @if($recentOrders->isEmpty())
                <div class="empty-dashboard">
                    <i class="fas fa-box-open"></i>
                    <p>You haven't placed any orders yet.</p>
                </div>
            @else
                @foreach($recentOrders as $order)
                <div class="recent-order-item">
                    <div>
                        <div class="order-id">#{{ $order->tracking_id }}</div>
                        <div class="order-date">{{ $order->created_at->format('M d, Y') }}</div>
                    </div>
                    <div style="text-align: right;">
                        <div class="order-total">TShs {{ number_format($order->total_amount, 0) }}</div>
                        <div style="font-size: 12px; color: #64748b;">{{ $order->order_status }}</div>
                    </div>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
