@extends('layouts.app')

@section('title', 'Admin Dashboard - Taigon Investments')

@section('content')
<div class="admin-layout">
    <!-- Sidebar -->
    <aside class="admin-sidebar">
        <div class="sidebar-card">
            <div class="sidebar-header">
                <i class="fas fa-chart-line"></i> Admin Menu
            </div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="active">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.orders.index') }}">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.products.index') }}">
                        <i class="fas fa-box"></i> Products
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reviews.index') }}">
                        <i class="fas fa-star"></i> Reviews
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.promotions.index') }}">
                        <i class="fas fa-tags"></i> Promotions
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.quotations.index') }}">
                        <i class="fas fa-file-invoice-dollar"></i> Quotations / RFQ
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.payments.index') }}">
                        <i class="fas fa-money-check-alt"></i> Payments
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.delivery-zones.index') }}">
                        <i class="fas fa-map-marked-alt"></i> Delivery Zones
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.returns.index') }}">
                        <i class="fas fa-undo-alt"></i> Returns &amp; Refunds
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.services.index') }}">
                        <i class="fas fa-tools"></i> IT Services
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.reports.index') }}">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="admin-content">
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card tg-reveal" style="--tg-stagger: 0;">
                <div class="stat-header">
                    <span>Total Orders</span>
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['total_orders'] ?? 0 }}">{{ $stats['total_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 1;">
                <div class="stat-header">
                    <span>Completed</span>
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['completed_orders'] ?? 0 }}">{{ $stats['completed_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 2;">
                <div class="stat-header">
                    <span>Pending</span>
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['pending_orders'] ?? 0 }}">{{ $stats['pending_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 3;">
                <div class="stat-header">
                    <span>Products</span>
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['total_products'] ?? 0 }}">{{ $stats['total_products'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 4;">
                <div class="stat-header">
                    <span>Customers</span>
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['total_customers'] ?? 0 }}">{{ $stats['total_customers'] ?? 0 }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <span>Revenue</span>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-value">TShs {{ number_format($stats['total_revenue'] ?? 0, 0) }}</div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="card">
            <div class="card-header">
                <span><i class="fas fa-clock"></i> Recent Orders</span>
                <a href="{{ route('admin.orders.index') }}" class="view-all">View All →</a>
            </div>
            <div class="card-body table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders ?? [] as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                                <td>{{ $order->created_at->format('M j, Y') }}</td>
                                <td>TShs {{ number_format($order->total_amount, 0) }}</td>
                                <td>
                                    <span class="status-badge status-{{ strtolower($order->order_status) }}">
                                        {{ $order->order_status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; color: var(--text-mid);">No orders found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock Products -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <span><i class="fas fa-exclamation-triangle"></i> Low Stock Products</span>
                <a href="{{ route('admin.products.low-stock') }}" class="view-all">View All →</a>
            </div>
            <div class="card-body table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts ?? [] as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category }}</td>
                                <td>
                                    <span style="color: var(--danger); font-weight: 600;">
                                        {{ $product->quantity }} units
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Restock
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; color: var(--text-mid);">All products are well stocked</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .admin-layout {
        display: flex;
        gap: 2rem;
        padding: 1rem 0;
    }
    .admin-sidebar {
        width: 280px;
        flex-shrink: 0;
    }
    .sidebar-card {
        background: white;
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        overflow: hidden;
        position: sticky;
        top: 100px;
    }
    .sidebar-header {
        padding: 1rem 1.25rem;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        font-weight: 600;
    }
    .sidebar-menu {
        list-style: none;
        padding: 0.5rem 0;
    }
    .sidebar-menu li a {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1.25rem;
        color: var(--text-mid);
        text-decoration: none;
        transition: all 0.2s;
    }
    .sidebar-menu li a:hover {
        background: rgba(14,165,233,0.05);
        color: var(--primary);
    }
    .sidebar-menu li a.active {
        background: rgba(14,165,233,0.1);
        color: var(--primary);
        font-weight: 600;
        border-right: 3px solid var(--primary);
    }
    .sidebar-menu li a i { width: 20px; }
    .admin-content { flex: 1; }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1.5rem;
        margin-bottom: 1.5rem;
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
        font-size: 0.8rem; color: var(--text-mid);
        text-transform: uppercase; font-weight: 500;
        margin-bottom: 0.5rem;
    }
    .stat-header i { font-size: 1.5rem; opacity: 0.5; }
    .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--text-dark); }
    .card {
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
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .view-all { color: var(--primary); text-decoration: none; font-size: 0.85rem; }
    .card-body { padding: 1.5rem; }
    .table-responsive { overflow-x: auto; }
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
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
    .data-table tr:hover { background: rgba(14,165,233,0.03); }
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
    .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.75rem; border-radius: var(--radius-sm); }
    .btn-warning {
        display: inline-flex; align-items: center; gap: 0.3rem;
        background: var(--warning); color: white;
        padding: 0.4rem 0.8rem; border-radius: var(--radius-sm);
        text-decoration: none; font-size: 0.75rem;
        transition: all 0.2s;
    }
    .btn-warning:hover { background: #d97706; }

    @media (max-width: 1024px) {
        .admin-sidebar { width: 100%; }
        .admin-layout { flex-direction: column; }
        .sidebar-card { position: static; }
        .sidebar-menu { display: flex; flex-wrap: wrap; gap: 0.5rem; padding: 1rem; }
        .sidebar-menu li a { padding: 0.5rem 1rem; border-radius: var(--radius-sm); }
        .sidebar-menu li a.active { border-right: none; border-bottom: 3px solid var(--primary); }
    }
    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr 1fr; gap: 1rem; }
        .admin-content { padding: 0; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
        .data-table { font-size: 0.8rem; }
        .data-table th, .data-table td { padding: 0.5rem; }
        .sidebar-menu { flex-direction: column; }
    }
</style>
@endsection
