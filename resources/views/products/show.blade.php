@extends('layouts.app')

@section('title', $product->name . ' - Taigon Investments')
@section('meta_description', $product->description ?? 'Premium IT products from Taigon Investments')

@section('content')
<div class="product-detail-grid">
    <!-- Image -->
    <div class="product-image-container tg-reveal">
        <img class="lazy"
             src="{{ asset('images/placeholder.svg') }}"
             data-src="{{ $product->image_url }}"
             alt="{{ $product->name }}"
             data-fallback="{{ asset('images/placeholder.svg') }}"
             onerror="this.src = this.dataset.fallback">
    </div>

    <!-- Info -->
    <div class="product-info-section tg-reveal" style="--tg-stagger: 1;">
        <div class="product-category-badge">
            <i class="fas fa-folder"></i> {{ $product->category }}
        </div>
        <h1 class="product-title">{{ $product->name }}</h1>
        <div class="product-price">TShs {{ number_format($product->price, 0) }}</div>

        <div class="product-description">
            {{ $product->description ?? 'No description available.' }}
        </div>

        <!-- Meta Information -->
        <div style="margin-bottom: 1.5rem;">
            <div class="meta-row">
                <span class="meta-label">Availability:</span>
                <span>
                    @php
                        $stockClass = $product->quantity > 10 ? 'in-stock' : ($product->quantity > 0 ? 'low-stock' : 'out-of-stock');
                        $stockIcon = $product->quantity > 0 ? 'fa-check-circle' : 'fa-times-circle';
                        $stockText = $product->quantity > 10 ? 'In Stock' : ($product->quantity > 0 ? "Only {$product->quantity} left" : 'Out of Stock');
                    @endphp
                    <span class="stock-badge {{ $stockClass }}">
                        <i class="fas {{ $stockIcon }}"></i> {{ $stockText }}
                    </span>
                </span>
            </div>
            @if($product->brand)
            <div class="meta-row">
                <span class="meta-label">Brand:</span>
                <span>{{ $product->brand }}</span>
            </div>
            @endif
            @if($product->model)
            <div class="meta-row">
                <span class="meta-label">Model:</span>
                <span>{{ $product->model }}</span>
            </div>
            @endif
            @if($product->warranty_months)
            <div class="meta-row">
                <span class="meta-label">Warranty:</span>
                <span>{{ $product->warranty_months }} months</span>
            </div>
            @endif
        </div>

        @if($product->quantity > 0)
            <form action="{{ route('cart.add') }}" method="POST" style="margin-bottom: 1.5rem;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="quantity-section">
                    <label>Quantity:</label>
                    <button type="button" class="qty-btn" data-delta="-1" data-max="{{ $product->quantity }}">-</button>
                    <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $product->quantity }}" class="qty-input">
                    <button type="button" class="qty-btn" data-delta="1" data-max="{{ $product->quantity }}">+</button>
                    <button type="submit" class="btn-primary" style="flex:1; justify-content:center; min-width:120px;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </form>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn-primary btn-buy-now">
                    <i class="fas fa-bolt"></i> Buy Now
                </button>
            </form>
        @else
            <button class="btn-primary out-of-stock-btn" disabled>
                <i class="fas fa-times-circle"></i> Out of Stock
            </button>
        @endif

        <div class="service-info">
            <p><i class="fas fa-truck"></i> Free delivery on orders over TShs 500,000</p>
            <p><i class="fas fa-shield-alt"></i> 1 year warranty on all products</p>
            <p><i class="fas fa-headset"></i> 24/7 technical support available</p>
            <p style="margin-bottom:0;"><i class="fas fa-undo-alt"></i> 7-day return policy for defective items</p>
        </div>
    </div>
</div>

<!-- Related Products -->
@if(isset($related) && $related->count() > 0)
    <h2 class="related-title">You Might Also Like</h2>
    <div class="related-grid">
        @foreach($related as $item)
            @include('partials.product-card', ['product' => $item])
        @endforeach
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qtyInput = document.getElementById('qty');
        if (!qtyInput) return;

        const max = parseInt(qtyInput.getAttribute('max')) || 999;

        function changeQty(delta) {
            let val = parseInt(qtyInput.value) || 1;
            val += delta;
            if (val < 1) val = 1;
            if (val > max) val = max;
            qtyInput.value = val;
        }

        document.querySelectorAll('.qty-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const delta = parseInt(this.getAttribute('data-delta')) || 0;
                changeQty(delta);
            });
        });
    });
</script>
@endsection
