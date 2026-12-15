@extends('layouts.app')

@section('title', ($promotion ? 'Edit' : 'Create') . ' Promotion - Admin')

@section('content')
@php
    $selectedProductIds = old('product_ids', $promotion ? $promotion->products->pluck('id')->all() : []);
    $currentScope = old('scope', $promotion?->scope ?? 'all');
@endphp
<div class="admin-page" style="padding: 1rem 0;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem;">
        <div>
            <h1 style="font-size:1.8rem; font-weight:800;">
                <i class="fas fa-tag" style="color:var(--emerald-bright);"></i>
                {{ $promotion ? 'Edit Promotion' : 'Create Promotion' }}
            </h1>
            <p style="color:var(--text-light);">Configure discounts, coupon codes, targeting, and usage limits</p>
        </div>
        <a href="{{ route('admin.promotions.index') }}" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> All Promotions
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ $promotion ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}" method="POST">
                @csrf
                @if($promotion) @method('PUT') @endif

                <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:1rem;">
                    <div class="form-group">
                        <label>Promotion Name *</label>
                        <input type="text" name="name" value="{{ old('name', $promotion?->name) }}" required placeholder="e.g. Back to Campus Tech Sale">
                        @error('name') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Coupon Code (Leave blank for automatic discount)</label>
                        <input type="text" name="code" value="{{ old('code', $promotion?->code) }}" placeholder="e.g. TAIGON10">
                        @error('code') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Discount Type *</label>
                        <select name="discount_type" required>
                            <option value="percentage" {{ old('discount_type', $promotion?->discount_type) === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                            <option value="fixed" {{ old('discount_type', $promotion?->discount_type) === 'fixed' ? 'selected' : '' }}>Fixed Amount (TShs)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Discount Value *</label>
                        <input type="number" step="0.01" min="0.01" name="discount_value" value="{{ old('discount_value', $promotion?->discount_value) }}" required>
                        @error('discount_value') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Applies To *</label>
                        <select name="scope" id="promoScopeSelect" required>
                            <option value="all" {{ $currentScope === 'all' ? 'selected' : '' }}>All Products / Entire Order</option>
                            <option value="category" {{ $currentScope === 'category' ? 'selected' : '' }}>Specific Category</option>
                            <option value="product" {{ $currentScope === 'product' ? 'selected' : '' }}>Specific Products</option>
                        </select>
                    </div>

                    <div class="form-group" id="categoryScopeField" style="{{ $currentScope === 'category' ? '' : 'display:none;' }}">
                        <label>Target Category *</label>
                        <select name="target_category">
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->categories_name }}" {{ old('target_category', $promotion?->target_category) === $cat->categories_name ? 'selected' : '' }}>
                                    {{ $cat->categories_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('target_category') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Minimum Order Amount (TShs)</label>
                        <input type="number" step="100" min="0" name="min_order_amount" value="{{ old('min_order_amount', $promotion?->min_order_amount) }}" placeholder="Optional">
                    </div>

                    <div class="form-group">
                        <label>Total Usage Limit</label>
                        <input type="number" min="1" name="usage_limit" value="{{ old('usage_limit', $promotion?->usage_limit) }}" placeholder="Unlimited">
                    </div>

                    <div class="form-group">
                        <label>Per-Customer Limit</label>
                        <input type="number" min="1" name="per_customer_limit" value="{{ old('per_customer_limit', $promotion?->per_customer_limit) }}" placeholder="Unlimited">
                    </div>

                    <div class="form-group">
                        <label>Start Date &amp; Time</label>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at', $promotion?->starts_at?->format('Y-m-d\TH:i')) }}">
                    </div>

                    <div class="form-group">
                        <label>Expiry Date &amp; Time</label>
                        <input type="datetime-local" name="ends_at" value="{{ old('ends_at', $promotion?->ends_at?->format('Y-m-d\TH:i')) }}">
                        @error('ends_at') <span style="color:var(--danger); font-size:0.8rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="form-group" id="productScopeField" style="{{ $currentScope === 'product' ? '' : 'display:none;' }} margin-top:0.5rem;">
                    <label>Select Target Products</label>
                    <select name="product_ids[]" multiple size="6">
                        @foreach($products as $prod)
                            <option value="{{ $prod->id }}" {{ in_array($prod->id, $selectedProductIds) ? 'selected' : '' }}>
                                {{ $prod->name }} ({{ $prod->category }})
                            </option>
                        @endforeach
                    </select>
                    <small style="color:var(--text-light);">Hold Ctrl/Cmd to select multiple products.</small>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="2">{{ old('description', $promotion?->description) }}</textarea>
                </div>

                <label style="display:inline-flex; align-items:center; gap:0.5rem; margin-bottom:1.25rem; cursor:pointer; font-weight:600;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $promotion?->is_active ?? true) ? 'checked' : '' }} style="width:auto;">
                    Active Promotion
                </label>

                <div style="display:flex; gap:1rem;">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> {{ $promotion ? 'Update Promotion' : 'Create Promotion' }}
                    </button>
                    <a href="{{ route('admin.promotions.index') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('promoScopeSelect')?.addEventListener('change', function() {
    document.getElementById('categoryScopeField').style.display = this.value === 'category' ? '' : 'none';
    document.getElementById('productScopeField').style.display = this.value === 'product' ? '' : 'none';
});
</script>
@endsection
