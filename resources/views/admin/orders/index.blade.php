@extends('layouts.app')

@section('title', 'All Orders - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <h1><i class="fas fa-shopping-cart"></i> All Orders</h1>
        <p>Manage all customer orders</p>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="filter-form">
            <div class="filter-group">
                <select name="status" onchange="this.form.submit()">
                    <option value="all">All Status</option>
                    <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    <option value="Processing" {{ request('status') == 'Processing' ? 'selected' : '' }}>Processing</option>
                    <option value="Shipped" {{ request('status') == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="Delivered" {{ request('status') == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
                    <option value="Cancelled" {{ request('status') == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <input type="text" name="search" placeholder="Search orders..." value="{{ request('search') }}">
                <button type="submit" class="btn-primary btn-sm">Search</button>
                <a href="{{ route('admin.orders.index') }}" class="btn-secondary btn-sm">Clear</a>
            </div>
        </form>
        <div class="status-counts">
            @foreach($statusCounts ?? [] as $status => $count)
                <span class="status-badge status-{{ $status }}">
                    {{ ucfirst($status) }}: {{ $count }}
                </span>
            @endforeach
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-body table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="select-all" onchange="toggleAll(this)">
                        </th>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Courier</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>
                                <input type="checkbox" class="order-checkbox" value="{{ $order->id }}">
                            </td>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->first_name }} {{ $order->last_name }}</td>
                            <td>{{ $order->email }}</td>
                            <td>{{ $order->created_at->format('M j, Y g:i A') }}</td>
                            <td>TShs {{ number_format($order->total_amount, 0) }}</td>
                            <td>
                                <span class="status-badge status-{{ strtolower($order->order_status) }}">
                                    {{ $order->order_status }}
                                </span>
                            </td>
                            <td>
                                @if($order->courier)
                                    {{ $order->courier->full_name }}
                                @else
                                    <span class="text-muted">Not assigned</span>
                                @endif
                            </td>
                            <td class="actions">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" onchange="this.form.submit()" class="status-select">
                                        <option value="Pending" {{ $order->order_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Processing" {{ $order->order_status == 'Processing' ? 'selected' : '' }}>Processing</option>
                                        <option value="Shipped" {{ $order->order_status == 'Shipped' ? 'selected' : '' }}>Shipped</option>
                                        <option value="Delivered" {{ $order->order_status == 'Delivered' ? 'selected' : '' }}>Delivered</option>
                                        <option value="Completed" {{ $order->order_status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                        <option value="Cancelled" {{ $order->order_status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No orders found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="pagination-wrap">
                {{ $orders->appends(request()->query())->links() }}
            </div>
            <form action="{{ route('admin.orders.bulk-action') }}" method="POST" class="bulk-actions">
                @csrf
                <div id="selected-orders-container"></div>
                <select name="action" required>
                    <option value="">Bulk Action</option>
                    <option value="process">Process</option>
                    <option value="ship">Ship</option>
                    <option value="deliver">Deliver</option>
                    <option value="cancel">Cancel</option>
                </select>
                <button type="submit" class="btn-primary btn-sm">Apply</button>
            </form>
        </div>
    </div>
</div>

<style>
    .admin-page { padding: 1rem 0; }
    .page-header { margin-bottom: 1.5rem; }
    .page-header h1 {
        font-size: 1.8rem; font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .page-header p { color: var(--text-mid); font-size: 0.95rem; }
    .filter-bar {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex; flex-wrap: wrap; gap: 1rem;
        align-items: center; justify-content: space-between;
    }
    .filter-form .filter-group {
        display: flex; gap: 0.5rem; flex-wrap: wrap;
        align-items: center;
    }
    .filter-group select, .filter-group input {
        padding: 0.5rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-md);
        font-size: 0.85rem;
    }
    .filter-group select:focus, .filter-group input:focus {
        outline: none; border-color: var(--primary);
    }
    .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.75rem; border-radius: var(--radius-sm); }
    .status-counts { display: flex; gap: 0.5rem; flex-wrap: wrap; }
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
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        overflow: hidden;
    }
    .card-body { padding: 1.5rem; }
    .card-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid var(--border);
        background: var(--surface-muted);
        display: flex; justify-content: space-between; align-items: center;
        flex-wrap: wrap; gap: 1rem;
    }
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
        white-space: nowrap;
    }
    .data-table tr:hover { background: rgba(14,165,233,0.03); }
    .data-table .text-center { text-align: center; }
    .data-table .text-muted { color: var(--text-light); }
    .actions { display: flex; gap: 0.3rem; flex-wrap: wrap; align-items: center; }
    .status-select {
        padding: 0.3rem 0.5rem;
        border: 1px solid rgba(148, 163, 184, 0.28);
        border-radius: var(--radius-sm);
        font-size: 0.7rem;
        cursor: pointer;
        background: rgba(15, 23, 42, 0.85);
        color: #f8fafc;
    }
    .status-select:focus { outline: none; border-color: var(--primary); }
    .bulk-actions { display: flex; gap: 0.5rem; align-items: center; }
    .bulk-actions select {
        padding: 0.4rem 0.8rem;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.8rem;
    }
    .pagination-wrap { display: flex; justify-content: center; }
    .pagination-wrap .pagination { margin: 0; }

    @media (max-width: 768px) {
        .filter-bar { flex-direction: column; align-items: stretch; }
        .filter-form .filter-group { flex-direction: column; }
        .status-counts { justify-content: center; }
        .card-footer { flex-direction: column; align-items: stretch; }
        .bulk-actions { justify-content: center; }
        .data-table { font-size: 0.75rem; }
        .data-table th, .data-table td { padding: 0.5rem; }
        .actions { flex-direction: column; align-items: stretch; }
    }
</style>

<script>
    function toggleAll(master) {
        document.querySelectorAll('.order-checkbox').forEach(cb => cb.checked = master.checked);
    }

    document.querySelector('.bulk-actions')?.addEventListener('submit', function(e) {
        const selected = document.querySelectorAll('.order-checkbox:checked');
        const container = document.getElementById('selected-orders-container');
        container.innerHTML = '';
        if (selected.length === 0) {
            e.preventDefault();
            alert('Please select at least one order.');
            return;
        }
        selected.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'order_ids[]';
            input.value = cb.value;
            container.appendChild(input);
        });
    });
</script>
@endsection