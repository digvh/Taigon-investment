<div class="product-card tg-reveal" style="--tg-stagger: {{ $staggerIndex ?? 0 }};">
    @if($product->quantity <= 5 && $product->quantity > 0)
        <span class="badge-stock low-stock">Low Stock</span>
    @elseif($product->quantity == 0)
        <span class="badge-stock out-of-stock">Out of Stock</span>
    @endif

    <div class="card-image">
        <img class="lazy"
             src="{{ asset('images/placeholder.svg') }}"
             data-src="{{ $product->image_url }}"
             alt="{{ $product->name }}"
             data-fallback="{{ asset('images/placeholder.svg') }}"
             onerror="this.src = this.dataset.fallback">
    </div>

    <div class="card-body">
        <div class="category">
            <i class="fas fa-folder"></i> {{ $product->category }}
        </div>
        <div class="name">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </div>
        <div class="price">TShs {{ number_format($product->price, 0) }}</div>
        <div class="stock-status {{ $product->quantity > 10 ? 'in-stock' : ($product->quantity > 0 ? 'low-stock' : 'out-of-stock') }}">
            <i class="fas {{ $product->quantity > 0 ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
            {{ $product->quantity > 10 ? 'In Stock' : ($product->quantity > 0 ? "Only {$product->quantity} left" : 'Out of Stock') }}
        </div>

        <div class="actions">
            @if($product->quantity > 0)
                @auth
                    <form action="{{ route('cart.add') }}" method="POST" style="flex:1;">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn-primary btn-cart">
                            <i class="fas fa-cart-plus"></i> Add to Cart
                        </button>
                    </form>
                @else
                    <a href="{{ route('login', ['product_id' => $product->id]) }}" class="btn-primary btn-cart">
                        <i class="fas fa-sign-in-alt"></i> Login to Buy
                    </a>
                @endauth
            @else
                <button class="btn-primary btn-cart disabled" disabled>
                    <i class="fas fa-times-circle"></i> Out of Stock
                </button>
            @endif
            <a href="{{ route('products.show', $product) }}" class="btn-view">
                <i class="fas fa-eye"></i>
            </a>
        </div>
    </div>
</div>
