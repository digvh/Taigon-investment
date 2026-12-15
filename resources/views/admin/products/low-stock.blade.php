@extends('layouts.app')

@section('title', 'Low Stock Products - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1><i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> Low Stock Products</h1>
            <p style="color: var(--text-light);">Products with 5 or fewer units remaining</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> All Products
        </a>
    </div>

    <div class="card">
        <div class="card-body" style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Quick Restock</th>
                        <th>Edit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category }}</td>
                            <td><span style="color: var(--warning); font-weight: 700;">{{ $product->quantity }} units</span></td>
                            <td>
                                <form action="{{ route('admin.products.restock', $product) }}" method="POST" style="display:flex; gap:0.5rem; align-items:center;">
                                    @csrf
                                    <input type="number" name="quantity" min="1" value="10" style="width:90px; padding:0.4rem 0.6rem;">
                                    <button type="submit" class="btn-primary" style="padding:0.45rem 0.9rem; font-size:0.8rem;">Restock</button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn-secondary" style="padding:0.4rem 0.85rem; font-size:0.8rem;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; color: var(--text-light); padding: 2rem 0;">
                                All active products have healthy stock levels.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:1.25rem;">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
