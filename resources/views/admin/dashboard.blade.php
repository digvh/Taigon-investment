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
                    <a href="{{ route('admin.notifications.index') }}">
                        <i class="fas fa-bell"></i> Notifications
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
        <!-- Date Filter & Quick Export Bar -->
        <div class="card" style="margin-bottom: 1.25rem;">
            <div class="card-body" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.85rem;">
                <form method="GET" action="{{ route('admin.dashboard') }}" style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
                    <strong style="font-size:0.85rem;"><i class="fas fa-calendar-alt"></i> Filter Period:</strong>
                    <input type="date" name="start_date" value="{{ $startDate }}" class="form-control" style="width:auto; padding:0.4rem 0.65rem; font-size:0.82rem;">
                    <span style="color:var(--text-light);">to</span>
                    <input type="date" name="end_date" value="{{ $endDate }}" class="form-control" style="width:auto; padding:0.4rem 0.65rem; font-size:0.82rem;">
                    <button type="submit" class="btn-primary" style="padding:0.45rem 0.9rem; font-size:0.82rem;">Apply</button>
                    @if($startDate || $endDate)
                        <a href="{{ route('admin.dashboard') }}" class="btn-secondary" style="padding:0.45rem 0.85rem; font-size:0.82rem;">Reset</a>
                    @endif
                </form>

                <form method="POST" action="{{ route('admin.reports.export') }}" style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                    @csrf
                    <input type="hidden" name="start_date" value="{{ $startDate }}">
                    <input type="hidden" name="end_date" value="{{ $endDate }}">
                    <select name="type" class="form-control" style="width:auto; padding:0.4rem 0.65rem; font-size:0.82rem;">
                        <option value="orders">Export Orders CSV</option>
                        <option value="payments">Export Payments CSV</option>
                        <option value="products">Export Products CSV</option>
                        <option value="quotations">Export Quotations CSV</option>
                        <option value="services">Export IT Services CSV</option>
                    </select>
                    <button type="submit" class="btn-secondary" style="padding:0.45rem 0.9rem; font-size:0.82rem;">
                        <i class="fas fa-file-csv"></i> Download CSV
                    </button>
                </form>
            </div>
        </div>

        <!-- Primary Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card tg-reveal" style="--tg-stagger: 0;">
                <div class="stat-header">
                    <span>Revenue Today</span>
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-value">TShs {{ number_format($stats['revenue_today'] ?? 0, 0) }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 1;">
                <div class="stat-header">
                    <span>Revenue This Month</span>
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-value">TShs {{ number_format($stats['revenue_this_month'] ?? 0, 0) }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 2;">
                <div class="stat-header">
                    <span>Total Revenue {{ ($startDate || $endDate) ? '(Filtered)' : '' }}</span>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-value">TShs {{ number_format($stats['total_revenue'] ?? 0, 0) }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 3;">
                <div class="stat-header">
                    <span>Total Orders</span>
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['total_orders'] ?? 0 }}">{{ $stats['total_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 4;">
                <div class="stat-header">
                    <span>Pending Orders</span>
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['pending_orders'] ?? 0 }}">{{ $stats['pending_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal" style="--tg-stagger: 5;">
                <div class="stat-header">
                    <span>Completed Orders</span>
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['completed_orders'] ?? 0 }}">{{ $stats['completed_orders'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal">
                <div class="stat-header">
                    <span>Low-Stock Products</span>
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['low_stock_products'] ?? 0 }}">{{ $stats['low_stock_products'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal">
                <div class="stat-header">
                    <span>Out-of-Stock Products</span>
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['out_of_stock_products'] ?? 0 }}">{{ $stats['out_of_stock_products'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal">
                <div class="stat-header">
                    <span>Pending Quotations</span>
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['pending_quotations'] ?? 0 }}">{{ $stats['pending_quotations'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal">
                <div class="stat-header">
                    <span>Active Service Jobs</span>
                    <i class="fas fa-tools"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['pending_service_requests'] ?? 0 }}">{{ $stats['pending_service_requests'] ?? 0 }}</div>
            </div>
            <div class="stat-card tg-reveal">
                <div class="stat-header">
                    <span>Total Customers</span>
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value" data-countup="{{ $stats['total_customers'] ?? 0 }}">{{ $stats['total_customers'] ?? 0 }}</div>
            </div>
        </div>

        <!-- Payment & Delivery Summaries -->
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(290px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-wallet"></i> Payment Summary</span>
                    <a href="{{ route('admin.payments.index') }}" class="view-all">Manage &rarr;</a>
                </div>
                <div class="card-body" style="display:grid; gap:0.55rem; font-size:0.9rem;">
                    <div style="display:flex; justify-content:space-between;"><span>Verified Paid:</span><strong style="color:#059669;">TShs {{ number_format($paymentSummaries['paid_total'] ?? 0, 0) }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>Pending ({{ $paymentSummaries['pending_count'] ?? 0 }}):</span><strong>TShs {{ number_format($paymentSummaries['pending_total'] ?? 0, 0) }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>Failed Count:</span><strong style="color:#dc2626;">{{ $paymentSummaries['failed_count'] ?? 0 }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>Refunded Total:</span><strong>TShs {{ number_format($paymentSummaries['refunded_total'] ?? 0, 0) }}</strong></div>
                    @if(isset($paymentSummaries['by_method']) && $paymentSummaries['by_method']->count() > 0)
                        <div style="margin-top:0.5rem; padding-top:0.5rem; border-top:1px solid var(--border); font-size:0.82rem;">
                            @foreach($paymentSummaries['by_method'] as $m)
                                <div style="display:flex; justify-content:space-between;">
                                    <span>{{ ucwords(str_replace('_', ' ', $m->provider)) }} ({{ $m->tx_count }})</span>
                                    <span>TShs {{ number_format($m->total_amount, 0) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-truck"></i> Delivery &amp; Fulfillment Summary</span>
                    <a href="{{ route('admin.delivery-zones.index') }}" class="view-all">Zones &rarr;</a>
                </div>
                <div class="card-body" style="display:grid; gap:0.55rem; font-size:0.9rem;">
                    <div style="display:flex; justify-content:space-between;"><span>Processing:</span><strong>{{ $deliverySummaries['processing_count'] ?? 0 }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>In Transit (Shipped):</span><strong>{{ $deliverySummaries['in_transit_count'] ?? 0 }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>Delivered / Completed:</span><strong style="color:#059669;">{{ $deliverySummaries['delivered_count'] ?? 0 }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>Cancelled:</span><strong>{{ $deliverySummaries['cancelled_count'] ?? 0 }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>Open Returns:</span><strong>{{ $deliverySummaries['open_returns_count'] ?? 0 }}</strong></div>
                    <div style="display:flex; justify-content:space-between;"><span>Delivery Fees Billed:</span><strong>TShs {{ number_format($deliverySummaries['delivery_fees_total'] ?? 0, 0) }}</strong></div>
                </div>
            </div>
        </div>

        <!-- Best-Selling Products & Top Categories -->
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:1.25rem; margin-bottom:1.5rem;">
            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-trophy"></i> Best-Selling Products</span>
                </div>
                <div class="card-body table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bestSellingProducts ?? [] as $bp)
                                <tr>
                                    <td>{{ $bp->name }}</td>
                                    <td><strong>{{ $bp->units_sold }}</strong></td>
                                    <td>TShs {{ number_format($bp->revenue, 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;">No sales recorded in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span><i class="fas fa-layer-group"></i> Top Product Categories</span>
                </div>
                <div class="card-body table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Category</th>
                                <th>Units</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCategories ?? [] as $cat)
                                <tr>
                                    <td>{{ $cat->category ?: 'Uncategorized' }}</td>
                                    <td><strong>{{ $cat->units_sold }}</strong></td>
                                    <td>TShs {{ number_format($cat->revenue, 0) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" style="text-align:center;">No category sales in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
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

        <!-- Low Stock & Out of Stock Products -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <span><i class="fas fa-exclamation-triangle"></i> Low Stock &amp; Out-of-Stock Products</span>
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
                        @foreach($outOfStockProducts ?? [] as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category }}</td>
                                <td><span style="color: #dc2626; font-weight: 700;">Out of Stock (0)</span></td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Restock
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        @foreach($lowStockProducts ?? [] as $product)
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
                        @endforeach
                        @if(collect($outOfStockProducts ?? [])->isEmpty() && collect($lowStockProducts ?? [])->isEmpty())
                            <tr>
                                <td colspan="4" style="text-align:center; color: var(--text-mid);">All products are well stocked</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Customers -->
        <div class="card" style="margin-top: 1.5rem;">
            <div class="card-header">
                <span><i class="fas fa-user-plus"></i> Recent Customers</span>
                <a href="{{ route('admin.users.index') }}" class="view-all">View All →</a>
            </div>
            <div class="card-body table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Orders</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentCustomers ?? [] as $cust)
                            <tr>
                                <td>{{ $cust->full_name ?: $cust->username }}</td>
                                <td>{{ $cust->email }}</td>
                                <td>{{ $cust->orders_count }}</td>
                                <td>{{ $cust->created_at->format('M j, Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="text-align:center;">No customers found.</td></tr>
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
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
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
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 1.25rem;
        border: 1px solid var(--glass-border);
        transition: all 0.3s;
    }
    .stat-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-glow); border-color: var(--emerald-bright); }
    .stat-header {
        display: flex; justify-content: space-between;
        font-size: 0.8rem; color: var(--text-mid);
        text-transform: uppercase; font-weight: 500;
        margin-bottom: 0.5rem;
    }
    .stat-header i { font-size: 1.5rem; opacity: 0.65; color: var(--emerald-bright); }
    .stat-value { font-size: 1.8rem; font-weight: 700; color: #f8fafc; }
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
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
