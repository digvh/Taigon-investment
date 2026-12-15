<div class="product-card tg-reveal" style="--tg-stagger: {{ $staggerIndex ?? 0 }};">
    <div style="position:absolute; top:12px; left:12px; right:12px; z-index:2; display:flex; justify-content:space-between; gap:0.4rem; pointer-events:none;">
        <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
            @php $activePromo = $product->active_promotion; @endphp
            @if($activePromo)
                <span class="badge-stock" style="position:static; background:rgba(16,185,129,0.92); color:#03130d; border:none;">
                    {{ $activePromo['promotion']->badge_text }}
                </span>
            @elseif($product->has_discount)
                <span class="badge-stock" style="position:static; background:rgba(16,185,129,0.92); color:#03130d; border:none;">
                    -{{ $product->discount_percentage }}%
                </span>
            @endif
            @if($product->is_new_arrival)
                <span class="badge-stock" style="position:static; background:rgba(56,189,248,0.22); border:1px solid rgba(56,189,248,0.55); color:#bae6fd;">
                    New
                </span>
            @endif
            @if(($product->sales_count ?? 0) >= 5)
                <span class="badge-stock" style="position:static; background:rgba(251,191,36,0.2); border:1px solid rgba(251,191,36,0.5); color:#fde68a;">
                    Best Seller
                </span>
            @endif
        </div>
        <div>
            @if($product->quantity <= 5 && $product->quantity > 0)
                <span class="badge-stock low-stock" style="position:static;">Low Stock</span>
            @elseif($product->quantity == 0)
                <span class="badge-stock out-of-stock" style="position:static;">Out of Stock</span>
            @endif
        </div>
    </div>

    <div class="card-image">
        <a href="{{ route('products.show', $product) }}" style="display:block; width:100%; height:100%;">
            <img class="lazy"
                 src="{{ asset('images/placeholder.svg') }}"
                 data-src="{{ $product->image_url }}"
                 alt="{{ $product->name }}{{ $product->brand ? ' - ' . $product->brand : '' }}{{ $product->category_name ? ' (' . $product->category_name . ')' : '' }}"
                 loading="lazy"
                 data-fallback="{{ asset('images/placeholder.svg') }}"
                 onerror="this.src = this.dataset.fallback">
        </a>
    </div>

    <div class="card-body">
        <div class="category">
            <i class="fas fa-folder"></i> {{ $product->category_name }}
            @if($product->brand)
                <span style="color: var(--text-light); font-weight:500;">&bull; {{ $product->brand }}</span>
            @endif
        </div>
        <div class="name">
            <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
        </div>
        @if($product->sku)
            <div style="font-size:0.74rem; color:var(--text-light);">SKU: {{ $product->sku }}</div>
        @endif

        @if(($product->approved_reviews_count ?? 0) > 0)
            <div style="display:flex; align-items:center; gap:0.35rem; font-size:0.78rem; color:#fbbf24;">
                <i class="fas fa-star"></i>
                <strong>{{ number_format((float) $product->approved_reviews_avg_rating, 1) }}</strong>
                <span style="color:var(--text-light);">({{ $product->approved_reviews_count }})</span>
            </div>
        @endif

        <div class="price" style="display:flex; align-items:baseline; gap:0.5rem; flex-wrap:wrap;">
            @php $displayPrice = $product->promotional_price; @endphp
            <span>TShs {{ number_format($displayPrice, 0) }}</span>
            @if($displayPrice < (float) $product->price)
                <span style="font-size:0.85rem; color:var(--text-light); text-decoration:line-through; font-weight:500;">
                    TShs {{ number_format($product->price, 0) }}
                </span>
            @endif
        </div>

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
            <form action="{{ route('wishlist.add') }}" method="POST" class="wishlist-add-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit"
                        class="btn-view btn-wishlist"
                        title="Save to Wishlist"
                        aria-label="Save {{ $product->name }} to wishlist">
                    <i class="far fa-heart"></i>
                </button>
            </form>
            <form action="{{ route('compare.add') }}" method="POST" class="compare-add-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit"
                        class="btn-view btn-compare {{ in_array($product->id, session('compare_products', [])) ? 'is-compared' : '' }}"
                        title="Compare Product"
                        aria-label="Compare {{ $product->name }}">
                    <i class="fas fa-balance-scale"></i>
                </button>
            </form>
            <a href="{{ route('products.show', $product) }}" class="btn-view" title="View Specifications">
                <i class="fas fa-eye"></i>
            </a>
        </div>
    </div>
</div>
