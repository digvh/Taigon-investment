@extends('layouts.app')

@section('title', 'Add New Product - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div>
            <h1><i class="fas fa-plus"></i> Add New Product</h1>
            <p>Create a new product for your store</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                        @error('name') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->categories_name }}" {{ old('category') == $cat->categories_name ? 'selected' : '' }}>
                                    {{ $cat->categories_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Price (TShs) *</label>
                        <input type="number" name="price" step="1000" value="{{ old('price') }}" required>
                        @error('price') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Quantity / Stock *</label>
                        <input type="number" name="quantity" value="{{ old('quantity', 0) }}" required>
                        @error('quantity') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Brand</label>
                        <input type="text" name="brand" value="{{ old('brand') }}">
                        @error('brand') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Model</label>
                        <input type="text" name="model" value="{{ old('model') }}">
                        @error('model') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Warranty (Months)</label>
                        <input type="number" name="warranty_months" value="{{ old('warranty_months', 12) }}">
                        @error('warranty_months') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="out_of_stock" {{ old('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                        @error('status') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label>Description</label>
                        <textarea name="description" rows="4">{{ old('description') }}</textarea>
                        @error('description') <span class="error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label>Product Image</label>
                        <input type="file" name="image" accept="image/*">
                        <small>Max size: 2MB (JPG, PNG, WEBP, GIF)</small>
                        @error('image') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>

                @include('admin.products._advanced_fields', ['product' => null])

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Create Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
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
    .card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        border: 1px solid var(--glass-border);
        overflow: hidden;
    }
    .card-body { padding: 2rem; }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    .form-group { display: flex; flex-direction: column; gap: 0.25rem; }
    .form-group label {
        font-weight: 500; font-size: 0.85rem; color: var(--text-dark);
    }
    .form-group input, .form-group select, .form-group textarea {
        padding: 0.75rem 1rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        font-family: inherit;
        transition: all 0.2s;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
        outline: none; border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }
    .form-group .error {
        font-size: 0.75rem; color: var(--danger);
        margin-top: 0.25rem;
    }
    .full-width { grid-column: span 2; }
    .form-actions {
        display: flex; gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--border);
        grid-column: span 2;
    }
    small { font-size: 0.75rem; color: var(--text-light); margin-top: 0.25rem; }

    @media (max-width: 768px) {
        .form-grid { grid-template-columns: 1fr; }
        .full-width { grid-column: span 1; }
        .form-actions { grid-column: span 1; flex-direction: column; }
        .form-actions a, .form-actions button { width: 100%; justify-content: center; }
        .page-header { flex-direction: column; align-items: stretch; text-align: center; }
        .page-header .btn-secondary { justify-content: center; }
        .card-body { padding: 1.5rem; }
    }
</style>
@endsection