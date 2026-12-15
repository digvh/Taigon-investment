@extends('layouts.app')

@section('title', 'Products - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-box"></i> Products</h1>
            <p>Manage your product inventory</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn-primary">
            <i class="fas fa-plus"></i> Add New Product
        </a>
    </div>

    <!-- Filters -->
    <div class="filter-bar">
        <form method="GET" action="{{ route('admin.products.index') }}" class="filter-form">
            <div class="filter-group">
                <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}">
                <select name="category" onchange="this.form.submit()">
                    <option value="all">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->categories_name }}" {{ request('category') == $cat->categories_name ? 'selected' : '' }}>
                            {{ $cat->categories_name }}
                        </option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()">
                    <option value="all">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                </select>
                <button type="submit" class="btn-primary btn-sm">Filter</button>
                <a href="{{ route('admin.products.index') }}" class="btn-secondary btn-sm">Clear</a>
            </div>
        </form>
        <a href="{{ route('admin.products.low-stock') }}" class="btn-warning btn-sm">
            <i class="fas fa-exclamation-triangle"></i> Low Stock
        </a>
    </div>

    <!-- Products Table -->
    <div class="card">
        <div class="card-body table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>
                                <img src="{{ $product->image ? asset($product->image) : asset('images/placeholder.png') }}" 
                                     alt="{{ $product->name }}" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                            </td>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                @if($product->brand)
                                    <br><small class="text-muted">{{ $product->brand }}</small>
                                @endif
                            </td>
                            <td>{{ $product->category }}</td>
                            <td>TShs {{ number_format($product->price, 0) }}</td>
                            <td>
                                <span style="color: {{ $product->quantity > 10 ? 'var(--success)' : ($product->quantity > 0 ? 'var(--warning)' : 'var(--danger)') }}; font-weight: 600;">
                                    {{ $product->quantity }}
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-{{ $product->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $product->status)) }}
                                </span>
                            </td>
                            <td class="actions">
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No products found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $products->appends(request()->query())->links() }}
        </div>
    </div>
</div>

<style>
    .admin-page { padding: 1rem 0; }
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
    .filter-group input, .filter-group select {
        padding: 0.5rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: var(--radius-md);
        font-size: 0.85rem;
    }
    .filter-group input:focus, .filter-group select:focus {
        outline: none; border-color: var(--primary);
    }
    .btn-sm { padding: 0.4rem 0.8rem; font-size: 0.75rem; border-radius: var(--radius-sm); }
    .btn-warning {
        display: inline-flex; align-items: center; gap: 0.3rem;
        background: var(--warning); color: white;
        padding: 0.4rem 0.8rem; border-radius: var(--radius-sm);
        text-decoration: none; font-size: 0.75rem;
        transition: all 0.2s;
    }
    .btn-warning:hover { background: #d97706; }
    .btn-danger {
        display: inline-flex; align-items: center; gap: 0.3rem;
        background: var(--danger); color: white;
        padding: 0.4rem 0.8rem; border: none;
        border-radius: var(--radius-sm);
        font-size: 0.75rem; cursor: pointer;
        transition: all 0.2s;
    }
    .btn-danger:hover { background: #dc2626; }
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
    .status-badge {
        display: inline-flex; align-items: center; gap: 0.3rem;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem; font-size: 0.7rem; font-weight: 600;
    }
    .status-active { background: #d1fae5; color: #065f46; }
    .status-inactive { background: #fee2e2; color: #991b1b; }
    .status-out_of_stock { background: #fef3c7; color: #92400e; }
    .actions { display: flex; gap: 0.3rem; align-items: center; }

    @media (max-width: 768px) {
        .filter-bar { flex-direction: column; align-items: stretch; }
        .filter-form .filter-group { flex-direction: column; }
        .data-table { font-size: 0.75rem; }
        .data-table th, .data-table td { padding: 0.5rem; }
        .page-header { flex-direction: column; align-items: stretch; text-align: center; }
        .page-header .btn-primary { justify-content: center; }
    }
</style>
@endsection