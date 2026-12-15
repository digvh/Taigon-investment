@extends('layouts.app')

@section('title', 'My Account - Taigon Investments')

@section('content')
<div class="customer-dashboard">
    <div class="dashboard-header">
        <h1><i class="fas fa-user-circle"></i> My Account</h1>
        <p>Welcome back, {{ Auth::user()->full_name }}</p>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card tg-reveal" style="--tg-stagger: 0;">
            <div class="stat-header">
                <span>Total Orders</span>
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="stat-value" data-countup="{{ $totalOrders ?? 0 }}">{{ $totalOrders ?? 0 }}</div>
        </div>
        <div class="stat-card tg-reveal" style="--tg-stagger: 1;">
            <div class="stat-header">
                <span>Pending Orders</span>
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value" data-countup="{{ $pendingOrders ?? 0 }}">{{ $pendingOrders ?? 0 }}</div>
        </div>
        <div class="stat-card tg-reveal" style="--tg-stagger: 2;">
            <div class="stat-header">
                <span>Completed Orders</span>
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value" data-countup="{{ $completedOrders ?? 0 }}">{{ $completedOrders ?? 0 }}</div>
        </div>
        <div class="stat-card tg-reveal" style="--tg-stagger: 3;">
            <div class="stat-header">
                <span>Total Spent</span>
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-value" data-countup="{{ $totalSpent ?? 0 }}" data-prefix="TShs ">TShs {{ number_format($totalSpent ?? 0, 0) }}</div>
        </div>
    </div>

    <div class="dashboard-grid">
        <!-- Quick Links -->
        <div class="quick-links-card">
            <h3><i class="fas fa-link"></i> Quick Links</h3>
            <ul>
                <li><a href="{{ route('customer.profile') }}"><i class="fas fa-user"></i> My Profile</a></li>
                <li><a href="{{ route('customer.orders.index') }}"><i class="fas fa-list"></i> My Orders</a></li>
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
            <div class="card-body">
                @if(isset($recentOrders) && $recentOrders->count() > 0)
                    @foreach($recentOrders as $order)
                        <div class="recent-order">
                            <div class="order-info">
                                <span class="order-id">#{{ $order->id }}</span>
                                <span class="order-date">{{ $order->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="order-info">
                                <span class="order-total">TShs {{ number_format($order->total_amount, 0) }}</span>
                                <span class="status-badge status-{{ strtolower($order->order_status) }}">
                                    {{ $order->order_status }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="no-orders">You haven't placed any orders yet.</p>
                    <a href="{{ route('products.index') }}" class="btn-primary">Start Shopping</a>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .customer-dashboard { padding: 1rem 0; }
    .dashboard-header { margin-bottom: 2rem; }
    .dashboard-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .dashboard-header p { color: var(--text-mid); font-size: 0.95rem; }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .stat-card {
        background: white;
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        border: 1px solid var(--border);
        transition: all 0.3s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
    .stat-header {
        display: flex; justify-content: space-between;
        font-size: 0.8rem; color: var(--text-mid); text-transform: uppercase;
        font-weight: 500; margin-bottom: 0.5rem;
    }
    .stat-header i { font-size: 1.5rem; opacity: 0.5; }
    .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); }
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 2rem;
    }
    .quick-links-card {
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        padding: 1.5rem;
        height: fit-content;
    }
    .quick-links-card h3 {
        margin-bottom: 1rem;
        font-size: 1.1rem;
        color: var(--text-dark);
    }
    .quick-links-card ul { list-style: none; }
    .quick-links-card ul li { margin-bottom: 0.75rem; }
    .quick-links-card ul li a {
        display: flex; align-items: center; gap: 0.75rem;
        color: var(--text-mid); text-decoration: none;
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-sm);
        transition: all 0.2s;
    }
    .quick-links-card ul li a:hover {
        background: rgba(14,165,233,0.05);
        color: var(--primary);
    }
    .quick-links-card ul li a i { width: 20px; color: var(--primary); }
    .recent-orders-card {
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        overflow: hidden;
    }
    .card-header {
        padding: 1rem 1.5rem;
        background: var(--surface-muted);
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        display: flex; justify-content: space-between; align-items: center;
    }
    .view-all { color: var(--primary); text-decoration: none; font-size: 0.85rem; }
    .card-body { padding: 1.5rem; }
    .recent-order {
        display: flex; justify-content: space-between; align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border);
    }
    .recent-order:last-child { border-bottom: none; }
    .order-info { display: flex; align-items: center; gap: 1rem; }
    .order-id { font-weight: 600; font-size: 0.95rem; }
    .order-date { color: var(--text-light); font-size: 0.8rem; }
    .order-total { font-weight: 600; color: var(--primary-dark); }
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
    .no-orders { text-align: center; color: var(--text-mid); padding: 1rem 0; }

    @media (max-width: 768px) {
        .dashboard-grid { grid-template-columns: 1fr; }
        .stats-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
        .recent-order { flex-direction: column; gap: 0.5rem; align-items: flex-start; }
    }
</style>
@endsection