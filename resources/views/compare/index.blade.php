@extends('layouts.app')

@section('title', 'Compare Products - Taigon Investments')
@section('meta_description', 'Compare IT hardware prices, specifications, warranty, and stock side by side at Taigon Investments.')

@section('content')
<div class="compare-page">
    <div class="compare-header tg-reveal">
        <div>
            <h1><i class="fas fa-balance-scale"></i> Product Comparison</h1>
            <p>Compare up to 4 products side by side across price, warranty, availability, and technical specifications</p>
        </div>

        @if($products->count() > 0)
            <div class="compare-toolbar">
                <label class="diff-toggle">
                    <input type="checkbox" id="highlightDiffToggle">
                    <span>Highlight Differences</span>
                </label>
                <a href="{{ route('products.index') }}" class="btn-secondary" style="padding:0.55rem 1.1rem; font-size:0.85rem;">
                    <i class="fas fa-plus"></i> Add Product ({{ $products->count() }}/4)
                </a>
                <form action="{{ route('compare.clear') }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger" style="padding:0.55rem 1.1rem; font-size:0.85rem;">
                        <i class="fas fa-trash"></i> Clear All
                    </button>
                </form>
            </div>
        @endif
    </div>

    @if($products->count() > 0)
        <div class="glass-panel compare-table-wrap tg-reveal">
            <table class="compare-table" id="compareTable">
                <thead>
                    <tr>
                        <th class="sticky-col">Product</th>
                        @foreach($products as $product)
                            <th>
                                <div class="compare-product-head">
                                    <form action="{{ route('compare.remove', $product) }}" method="POST" class="remove-compare-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="compare-remove-btn" title="Remove from comparison" aria-label="Remove {{ $product->name }}">
                                            &times;
                                        </button>
                                    </form>
                                    <a href="{{ route('products.show', $product) }}" class="compare-thumb">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                    </a>
                                    <span class="compare-cat">{{ $product->category_name }}</span>
                                    <a href="{{ route('products.show', $product) }}" class="compare-title">
                                        {{ $product->name }}
                                    </a>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="compare-row">
                        <td class="sticky-col attr-label">Price</td>
                        @foreach($products as $product)
                            <td class="compare-val" data-val="{{ $product->effective_price }}">
                                <div class="compare-price">TShs {{ number_format($product->effective_price, 0) }}</div>
                                @if($product->has_discount)
                                    <div class="compare-old-price">
                                        TShs {{ number_format($product->price, 0) }}
                                        <span class="save-tag">-{{ $product->discount_percentage }}%</span>
                                    </div>
                                @endif
                            </td>
                        @endforeach
                    </tr>

                    <tr class="compare-row">
                        <td class="sticky-col attr-label">Availability</td>
                        @foreach($products as $product)
                            @php
                                $stockLabel = $product->quantity > 10 ? 'In Stock' : ($product->quantity > 0 ? "Only {$product->quantity} left" : 'Out of Stock');
                                $stockClass = $product->quantity > 10 ? 'in-stock' : ($product->quantity > 0 ? 'low-stock' : 'out-of-stock');
                            @endphp
                            <td class="compare-val" data-val="{{ $stockLabel }}">
                                <span class="stock-status {{ $stockClass }}" style="justify-content:center;">
                                    <i class="fas {{ $product->quantity > 0 ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                    {{ $stockLabel }}
                                </span>
                            </td>
                        @endforeach
                    </tr>

                    <tr class="compare-row">
                        <td class="sticky-col attr-label">Warranty</td>
                        @foreach($products as $product)
                            @php $warrantyText = $product->warranty_months ? $product->warranty_months . ' months' : 'Not specified'; @endphp
                            <td class="compare-val" data-val="{{ $warrantyText }}">{{ $warrantyText }}</td>
                        @endforeach
                    </tr>

                    <tr class="compare-row">
                        <td class="sticky-col attr-label">Brand</td>
                        @foreach($products as $product)
                            <td class="compare-val" data-val="{{ $product->brand ?: '—' }}">{{ $product->brand ?: '—' }}</td>
                        @endforeach
                    </tr>

                    <tr class="compare-row">
                        <td class="sticky-col attr-label">Model</td>
                        @foreach($products as $product)
                            <td class="compare-val" data-val="{{ $product->model ?: '—' }}">{{ $product->model ?: '—' }}</td>
                        @endforeach
                    </tr>

                    <tr class="compare-row">
                        <td class="sticky-col attr-label">SKU</td>
                        @foreach($products as $product)
                            <td class="compare-val" data-val="{{ $product->sku ?: '—' }}">{{ $product->sku ?: '—' }}</td>
                        @endforeach
                    </tr>

                    @foreach($specRows as $specKey => $specLabel)
                        <tr class="compare-row">
                            <td class="sticky-col attr-label">{{ $specLabel }}</td>
                            @foreach($products as $product)
                                @php
                                    $spec = $product->specifications->firstWhere('spec_key', $specKey);
                                    $specVal = $spec ? $spec->spec_value : '—';
                                @endphp
                                <td class="compare-val" data-val="{{ $specVal }}">{{ $specVal }}</td>
                            @endforeach
                        </tr>
                    @endforeach

                    <tr>
                        <td class="sticky-col attr-label">Purchase</td>
                        @foreach($products as $product)
                            <td>
                                <div style="display:grid; gap:0.5rem;">
                                    @if($product->quantity > 0)
                                        @auth
                                            <form action="{{ route('cart.add') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="btn-primary" style="width:100%; padding:0.55rem 0.9rem; font-size:0.82rem;">
                                                    <i class="fas fa-cart-plus"></i> Add to Cart
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('login', ['product_id' => $product->id]) }}" class="btn-primary" style="width:100%; padding:0.55rem 0.9rem; font-size:0.82rem;">
                                                <i class="fas fa-sign-in-alt"></i> Login to Buy
                                            </a>
                                        @endauth
                                    @endif
                                    <a href="{{ route('products.show', $product) }}" class="btn-secondary" style="width:100%; padding:0.5rem 0.9rem; font-size:0.8rem;">
                                        View Product
                                    </a>
                                </div>
                            </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    @else
        <div class="glass-panel tg-reveal" style="padding: 3.25rem 1.5rem; text-align: center;">
            <i class="fas fa-balance-scale" style="font-size: 3rem; color: var(--emerald-bright); margin-bottom: 1rem;"></i>
            <h2 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Your Comparison List is Empty</h2>
            <p style="color: var(--text-light); max-width: 460px; margin: 0 auto 1.5rem;">
                Select up to 4 products from the catalog to compare their specifications, pricing, warranty, and availability side by side.
            </p>
            <a href="{{ route('products.index') }}" class="btn-primary">
                <i class="fas fa-laptop"></i> Browse Hardware Catalog
            </a>
        </div>
    @endif
</div>

<style>
    .compare-page { padding: 1rem 0; }
    .compare-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    .compare-header h1 {
        font-size: 1.85rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ffffff 0%, #34d399 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .compare-header p { color: var(--text-light); font-size: 0.95rem; margin-top: 0.25rem; }
    .compare-toolbar { display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; }
    .diff-toggle {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.5rem 0.9rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid var(--glass-border);
        font-size: 0.84rem;
        cursor: pointer;
    }
    .diff-toggle input { width: auto; }
    .compare-table-wrap { overflow-x: auto; padding: 0; }
    .compare-table {
        width: 100%;
        min-width: 680px;
        border-collapse: collapse;
    }
    .compare-table th,
    .compare-table td {
        padding: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        border-right: 1px solid rgba(255, 255, 255, 0.05);
        text-align: center;
        vertical-align: middle;
        min-width: 210px;
    }
    .compare-table .sticky-col {
        position: sticky;
        left: 0;
        z-index: 2;
        background: rgba(8, 20, 15, 0.96);
        text-align: left;
        min-width: 155px;
        width: 165px;
    }
    .attr-label { font-weight: 700; color: var(--emerald-bright); font-size: 0.86rem; }
    .compare-product-head {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.45rem;
        padding-top: 0.5rem;
    }
    .compare-remove-btn {
        position: absolute;
        top: 0;
        right: 0;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        border: 1px solid rgba(248, 113, 113, 0.4);
        background: rgba(239, 68, 68, 0.16);
        color: #fecaca;
        cursor: pointer;
        font-size: 1rem;
        line-height: 1;
    }
    .compare-thumb {
        width: 120px;
        height: 90px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
        display: block;
    }
    .compare-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .compare-cat { font-size: 0.74rem; color: var(--emerald-bright); text-transform: uppercase; font-weight: 600; }
    .compare-title { font-size: 0.96rem; font-weight: 700; color: var(--text-dark); }
    .compare-title:hover { color: var(--emerald-bright); }
    .compare-price { font-size: 1.1rem; font-weight: 800; color: #38bdf8; }
    .compare-old-price { font-size: 0.8rem; color: var(--text-light); text-decoration: line-through; }
    .save-tag {
        display: inline-block;
        margin-left: 0.35rem;
        padding: 0.1rem 0.4rem;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.25);
        color: #6ee7b7;
        text-decoration: none;
        font-weight: 700;
    }
    .compare-row.is-different {
        background: rgba(16, 185, 129, 0.09);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggle = document.getElementById('highlightDiffToggle');
    if (!toggle) return;

    toggle.addEventListener('change', function() {
        document.querySelectorAll('#compareTable tr.compare-row').forEach(row => {
            const vals = Array.from(row.querySelectorAll('.compare-val')).map(td => td.dataset.val);
            const unique = new Set(vals);
            row.classList.toggle('is-different', toggle.checked && unique.size > 1);
        });
    });
});
</script>
@endsection
