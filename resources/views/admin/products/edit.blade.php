@extends('layouts.app')

@section('title', 'Edit Product - Admin')

@section('content')
<div class="admin-page">
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1><i class="fas fa-edit"></i> Edit Product</h1>
            <p style="color: var(--text-light);">Update product details for {{ $product->name }}</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1rem;">
                    <div class="form-group">
                        <label>Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
                        @error('name') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Category *</label>
                        <select name="category" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->categories_name }}" {{ old('category', $product->getRawOriginal('category')) == $cat->categories_name ? 'selected' : '' }}>
                                    {{ $cat->categories_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Price (TShs) *</label>
                        <input type="number" name="price" step="100" min="0" value="{{ old('price', $product->price) }}" required>
                        @error('price') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Quantity / Stock *</label>
                        <input type="number" name="quantity" min="0" value="{{ old('quantity', $product->quantity) }}" required>
                        @error('quantity') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Brand</label>
                        <input type="text" name="brand" value="{{ old('brand', $product->brand) }}">
                    </div>

                    <div class="form-group">
                        <label>Model</label>
                        <input type="text" name="model" value="{{ old('model', $product->model) }}">
                    </div>

                    <div class="form-group">
                        <label>Warranty (Months)</label>
                        <input type="number" name="warranty_months" min="0" value="{{ old('warranty_months', $product->warranty_months) }}">
                    </div>

                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" required>
                            <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="out_of_stock" {{ old('status', $product->status) == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Replace Product Image (Optional)</label>
                    <input type="file" name="image" accept="image/*">
                    <small style="color: var(--text-light);">Current image: {{ $product->image ?? 'None' }}</small>
                </div>

                @include('admin.products._advanced_fields', ['product' => $product])

                <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-top:1.5rem;">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
