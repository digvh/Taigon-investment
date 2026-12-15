@extends('layouts.app')

@section('title', $product->name . ($product->brand ? ' (' . $product->brand . ')' : '') . ' - Buy in Arusha, Tanzania | Taigon Investments')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags((string) ($product->description ?: $product->name . ' available at Taigon Investments, Arusha, Tanzania.')), 158))
@section('meta_keywords', implode(', ', array_filter([$product->name, $product->brand, $product->model, $product->category_name, 'Taigon Investments Tanzania', 'Arusha IT Store', $product->sku])))
@section('canonical_url', route('products.show', $product))
@section('og_type', 'product')
@section('og_title', $product->name . ' - Taigon Investments Tanzania')
@section('og_image', $product->image_url)

@push('og_extra')
<meta property="product:price:amount" content="{{ number_format((float) $product->promotional_price, 2, '.', '') }}">
<meta property="product:price:currency" content="TZS">
<meta property="product:availability" content="{{ ($product->quantity > 0 && $product->status === 'active') ? 'in stock' : 'out of stock' }}">
@endpush

@push('structured_data')
@php
    $seoPrice = $product->promotional_price;
    $seoInStock = $product->quantity > 0 && $product->status === 'active';
    $ratingStats = $product->rating_summary;
    $productSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name,
        'description' => strip_tags((string) ($product->description ?: $product->name)),
        'image' => $product->gallery_urls,
        'url' => route('products.show', $product),
        'category' => $product->category_name,
        'offers' => [
            '@type' => 'Offer',
            'url' => route('products.show', $product),
            'priceCurrency' => 'TZS',
            'price' => number_format((float) $seoPrice, 2, '.', ''),
            'priceValidUntil' => now()->addMonths(6)->format('Y-m-d'),
            'availability' => $seoInStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'itemCondition' => 'https://schema.org/NewCondition',
            'seller' => [
                '@type' => 'Organization',
                'name' => 'Taigon Investments',
            ],
        ],
    ];
    if (!empty($product->sku)) {
        $productSchema['sku'] = $product->sku;
    }
    if (!empty($product->barcode)) {
        $productSchema['gtin'] = $product->barcode;
    }
    if (!empty($product->brand)) {
        $productSchema['brand'] = [
            '@type' => 'Brand',
            'name' => $product->brand,
        ];
    }
    if (($ratingStats['count'] ?? 0) > 0) {
        $productSchema['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (string) $ratingStats['average'],
            'reviewCount' => (int) $ratingStats['count'],
        ];
    }
    $categorySlug = \Illuminate\Support\Str::slug((string) $product->category_name);
    $breadcrumbSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Products', 'item' => route('products.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $product->category_name, 'item' => $categorySlug ? route('products.category', $categorySlug) : route('products.index')],
            ['@type' => 'ListItem', 'position' => 4, 'name' => $product->name, 'item' => route('products.show', $product)],
        ],
    ];
@endphp
<script type="application/ld+json">@json($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
<script type="application/ld+json">@json($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)</script>
@endpush

@section('content')
<nav aria-label="Breadcrumb" style="font-size:0.84rem; color:var(--text-light); margin-bottom:1.25rem; display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
    <a href="{{ route('home') }}" style="color:var(--text-light); text-decoration:none;">Home</a>
    <span>/</span>
    <a href="{{ route('products.index') }}" style="color:var(--text-light); text-decoration:none;">Products</a>
    @if($product->category_name)
        <span>/</span>
        @php $bcSlug = \Illuminate\Support\Str::slug((string) $product->category_name); @endphp
        <a href="{{ $bcSlug ? route('products.category', $bcSlug) : route('products.index') }}" style="color:var(--text-light); text-decoration:none;">{{ $product->category_name }}</a>
    @endif
    <span>/</span>
    <span style="color:var(--emerald-bright); font-weight:600;">{{ $product->name }}</span>
</nav>

@php
    $galleryUrls = $product->gallery_urls;
    $variants = $product->activeVariants;
    $defaultVariant = $variants->first();
    $activePromo = $product->active_promotion;
    $initialPrice = $defaultVariant ? (float) $defaultVariant->price : $product->promotional_price;
    $initialMaxQty = $defaultVariant ? (int) $defaultVariant->stock_quantity : (int) $product->quantity;
    $initialSku = $defaultVariant && $defaultVariant->sku ? $defaultVariant->sku : $product->sku;
@endphp

<div class="product-detail-grid">
    <!-- Image Gallery with Zoom -->
    <div class="tg-reveal">
        <div class="product-image-container" id="mainImageZoomBox" title="Hover to zoom or click to enlarge">
            <img id="mainProductImage"
                 src="{{ $galleryUrls[0] }}"
                 alt="{{ $product->name }}{{ $product->brand ? ' - ' . $product->brand : '' }} ({{ $product->category_name }})"
                 data-fallback="{{ asset('images/placeholder.svg') }}"
                 onerror="this.src = this.dataset.fallback">
            <span class="zoom-hint"><i class="fas fa-search-plus"></i> Hover / Click to Zoom</span>
        </div>

        @if(count($galleryUrls) > 1)
            <div class="gallery-thumbs">
                @foreach($galleryUrls as $index => $url)
                    <button type="button"
                            class="gallery-thumb-btn {{ $index === 0 ? 'active' : '' }}"
                            data-image="{{ $url }}"
                            aria-label="View image {{ $index + 1 }}">
                        <img src="{{ $url }}" alt="{{ $product->name }} image {{ $index + 1 }}" loading="lazy">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Info -->
    <div class="product-info-section tg-reveal" style="--tg-stagger: 1;">
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center; margin-bottom:0.75rem;">
            <span class="product-category-badge">
                <i class="fas fa-folder"></i> {{ $product->category_name }}
            </span>
            @if($activePromo)
                <span class="product-category-badge" style="background:rgba(16,185,129,0.25); color:#6ee7b7;">
                    {{ $activePromo['promotion']->name }} ({{ $activePromo['promotion']->badge_text }})
                </span>
            @elseif($product->has_discount)
                <span class="product-category-badge" style="background:rgba(16,185,129,0.22); color:#6ee7b7;">
                    Save {{ $product->discount_percentage }}%
                </span>
            @endif
            @if($product->is_featured)
                <span class="product-category-badge" style="background:rgba(56,189,248,0.18); color:#bae6fd;">
                    Featured
                </span>
            @endif
        </div>

        <h1 class="product-title">{{ $product->name }}</h1>

        <div class="product-price" style="display:flex; align-items:baseline; gap:0.75rem; flex-wrap:wrap;">
            <span id="displayPrice">TShs {{ number_format($initialPrice, 0) }}</span>
            @if($initialPrice < (float) $product->price && !$defaultVariant)
                <span style="font-size:1.1rem; color:var(--text-light); text-decoration:line-through; font-weight:500;">
                    TShs {{ number_format($product->price, 0) }}
                </span>
            @endif
        </div>

        <div class="product-description">
            {{ $product->description ?? 'No description available.' }}
        </div>

        @if($variants->count() > 0)
            <div style="margin-bottom:1.5rem;">
                <div style="font-size:0.86rem; font-weight:700; color:var(--text-mid); margin-bottom:0.55rem;">
                    Select Configuration:
                </div>
                <div class="variant-pills">
                    @foreach($variants as $vIdx => $variant)
                        <button type="button"
                                class="variant-pill {{ $vIdx === 0 ? 'active' : '' }}"
                                data-variant-id="{{ $variant->id }}"
                                data-price="{{ (float) $variant->price }}"
                                data-stock="{{ (int) $variant->stock_quantity }}"
                                data-sku="{{ $variant->sku ?: $product->sku }}">
                            <span>{{ $variant->name }}</span>
                            <small>TShs {{ number_format($variant->price, 0) }}</small>
                        </button>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Meta Information -->
        <div class="meta-box">
            <div class="meta-row">
                <span class="meta-label">Availability:</span>
                <span id="stockStatusWrap">
                    @php
                        $stockClass = $initialMaxQty > 10 ? 'in-stock' : ($initialMaxQty > 0 ? 'low-stock' : 'out-of-stock');
                        $stockIcon = $initialMaxQty > 0 ? 'fa-check-circle' : 'fa-times-circle';
                        $stockText = $initialMaxQty > 10 ? 'In Stock' : ($initialMaxQty > 0 ? "Only {$initialMaxQty} left" : 'Out of Stock');
                    @endphp
                    <span class="stock-badge {{ $stockClass }}">
                        <i class="fas {{ $stockIcon }}"></i> {{ $stockText }}
                    </span>
                </span>
            </div>
            @if($initialSku)
                <div class="meta-row">
                    <span class="meta-label">SKU:</span>
                    <span id="displaySku">{{ $initialSku }}</span>
                </div>
            @endif
            @if($product->barcode)
                <div class="meta-row">
                    <span class="meta-label">Barcode:</span>
                    <span style="font-family:monospace;">{{ $product->barcode }}</span>
                </div>
            @endif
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

        @if($initialMaxQty > 0)
            <form action="{{ route('cart.add') }}" method="POST" style="margin-bottom: 1rem;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="variant_id" id="selectedVariantId" value="{{ $defaultVariant?->id }}">
                <div class="quantity-section">
                    <label>Quantity:</label>
                    <button type="button" class="qty-btn" data-delta="-1">-</button>
                    <input type="number" name="quantity" id="qty" value="1" min="1" max="{{ $initialMaxQty }}" class="qty-input">
                    <button type="button" class="qty-btn" data-delta="1">+</button>
                    <button type="submit" class="btn-primary" style="flex:1; justify-content:center; min-width:140px;">
                        <i class="fas fa-cart-plus"></i> Add to Cart
                    </button>
                </div>
            </form>
        @else
            <button class="btn-primary out-of-stock-btn" disabled>
                <i class="fas fa-times-circle"></i> Out of Stock
            </button>
        @endif

        <div style="display:flex; gap:0.65rem; flex-wrap:wrap; margin:0.9rem 0;">
            <form action="{{ route('wishlist.add') }}" method="POST" class="wishlist-add-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="btn-secondary" style="padding:0.55rem 1rem; font-size:0.85rem;">
                    <i class="far fa-heart"></i> Save to Wishlist
                </button>
            </form>
            <form action="{{ route('compare.add') }}" method="POST" class="compare-add-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="btn-secondary" style="padding:0.55rem 1rem; font-size:0.85rem;">
                    <i class="fas fa-balance-scale"></i>
                    {{ in_array($product->id, session('compare_products', [])) ? 'In Comparison' : 'Add to Compare' }}
                </button>
            </form>
            <a href="{{ route('compare.index') }}" class="btn-secondary" style="padding:0.55rem 1rem; font-size:0.85rem;">
                <i class="fas fa-columns"></i> View Compare ({{ count(session('compare_products', [])) }}/4)
            </a>
            <a href="{{ route('quotations.create', ['product_id' => $product->id, 'bulk' => 1]) }}" class="btn-secondary" style="padding:0.55rem 1rem; font-size:0.85rem;">
                <i class="fas fa-boxes"></i> Bulk Quote
            </a>
            <a href="https://wa.me/255740610143?text={{ rawurlencode('Hello Taigon Investments, I would like to buy/inquire about: ' . $product->name . ($product->sku ? ' (SKU: ' . $product->sku . ')' : '') . ' - ' . route('products.show', $product)) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn-secondary"
               style="padding:0.55rem 1rem; font-size:0.85rem; background:rgba(37,211,102,0.16); border-color:rgba(37,211,102,0.45); color:#86efac;">
                <i class="fab fa-whatsapp"></i> Ask / Order on WhatsApp
            </a>
        </div>

        <div class="service-info">
            <p><i class="fas fa-truck"></i> Fast delivery in Arusha &amp; across Tanzania</p>
            <p><i class="fas fa-shield-alt"></i> {{ $product->warranty_months ?? 12 }}-month local warranty</p>
            <p><i class="fas fa-headset"></i> Technical support &amp; installation available</p>
            <p style="margin-bottom:0;"><i class="fas fa-undo-alt"></i> 7-day return policy for defective items</p>
        </div>
    </div>
</div>

<!-- Technical Specifications -->
@if($product->specifications->count() > 0)
    <section class="glass-panel tg-reveal" style="padding: 1.75rem; margin-top: 2.5rem;">
        <h2 style="font-size: 1.4rem; font-weight: 800; margin-bottom: 1.15rem; color: var(--emerald-bright);">
            <i class="fas fa-microchip"></i> Technical Specifications
        </h2>
        <div class="specs-table-grid">
            @foreach($product->specifications as $spec)
                <div class="spec-item">
                    <span class="spec-item-label">{{ $spec->spec_label }}</span>
                    <span class="spec-item-value">{{ $spec->spec_value }}</span>
                </div>
            @endforeach
        </div>
    </section>
@endif

<!-- Verified Customer Reviews & Ratings -->
@php $ratingSummary = $product->rating_summary; @endphp
<section id="reviews" class="glass-panel tg-reveal" style="padding: 1.75rem; margin-top: 2.25rem;">
    <h2 style="font-size: 1.4rem; font-weight: 800; margin-bottom: 1.25rem; color: var(--emerald-bright);">
        <i class="fas fa-star"></i> Verified Customer Reviews
    </h2>

    <div class="reviews-overview-grid">
        <div class="rating-summary-box">
            <div class="rating-big">{{ number_format($ratingSummary['average'], 1) }}</div>
            <div style="color:#fbbf24; margin:0.35rem 0;">
                @for($s = 1; $s <= 5; $s++)
                    <i class="{{ $s <= round($ratingSummary['average']) ? 'fas' : 'far' }} fa-star"></i>
                @endfor
            </div>
            <div style="font-size:0.85rem; color:var(--text-light);">
                Based on {{ $ratingSummary['count'] }} verified {{ \Illuminate\Support\Str::plural('review', $ratingSummary['count']) }}
            </div>
        </div>

        <div class="rating-bars">
            @foreach($ratingSummary['distribution'] as $star => $dist)
                <div class="rating-bar-row">
                    <span>{{ $star }} <i class="fas fa-star" style="color:#fbbf24; font-size:0.75rem;"></i></span>
                    <div class="rating-track">
                        <div class="rating-fill" style="width: {{ $dist['percent'] }}%;"></div>
                    </div>
                    <span style="text-align:right; color:var(--text-light);">{{ $dist['count'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @auth
        @if(!empty($canReviewOrderId))
            <form action="{{ route('reviews.store', $product) }}" method="POST" enctype="multipart/form-data" class="review-form-box">
                @csrf
                <h3 style="font-size:1.05rem; margin-bottom:0.85rem;">Write a Verified Review</h3>
                <div class="form-group">
                    <label>Your Rating *</label>
                    <select name="rating" required style="max-width:220px;">
                        <option value="5">5 Stars — Excellent</option>
                        <option value="4">4 Stars — Very Good</option>
                        <option value="3">3 Stars — Good</option>
                        <option value="2">2 Stars — Fair</option>
                        <option value="1">1 Star — Poor</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Review Title (Optional)</label>
                    <input type="text" name="title" maxlength="150" placeholder="Summarize your experience">
                </div>
                <div class="form-group">
                    <label>Your Review *</label>
                    <textarea name="comment" rows="3" required minlength="5" maxlength="2000" placeholder="Share how this hardware performs in real use..."></textarea>
                </div>
                <div class="form-group">
                    <label>Customer Photos (Optional, up to 3)</label>
                    <input type="file" name="photos[]" accept="image/*" multiple>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Submit Verified Review
                </button>
            </form>
        @else
            <div style="margin:1.25rem 0; padding:0.9rem 1.1rem; border-radius:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); color:var(--text-light); font-size:0.88rem;">
                <i class="fas fa-shield-alt" style="color:var(--emerald-bright);"></i>
                Only verified customers who have received this product (or have not yet reviewed their order) can submit a review.
            </div>
        @endif
    @else
        <div style="margin:1.25rem 0; padding:0.9rem 1.1rem; border-radius:12px; background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.08); color:var(--text-light); font-size:0.88rem;">
            <a href="{{ route('login') }}" style="color:var(--emerald-bright); font-weight:700;">Log in</a> with a verified purchase to review this product.
        </div>
    @endauth

    <div style="display:grid; gap:1rem; margin-top:1.5rem;">
        @forelse($product->approvedReviews as $review)
            <article class="review-card">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:0.5rem;">
                    <div>
                        <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                            <strong>{{ $review->user?->full_name ?: ($review->user?->username ?? 'Customer') }}</strong>
                            @if($review->is_verified_purchase)
                                <span style="padding:0.15rem 0.55rem; border-radius:999px; background:rgba(16,185,129,0.2); color:#6ee7b7; font-size:0.72rem; font-weight:700;">
                                    <i class="fas fa-check-circle"></i> Verified Purchase
                                </span>
                            @endif
                        </div>
                        <div style="color:#fbbf24; font-size:0.85rem; margin-top:0.25rem;">
                            @for($s = 1; $s <= 5; $s++)
                                <i class="{{ $s <= $review->rating ? 'fas' : 'far' }} fa-star"></i>
                            @endfor
                            <span style="color:var(--text-light); margin-left:0.4rem; font-size:0.78rem;">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <details>
                        <summary style="cursor:pointer; font-size:0.78rem; color:var(--text-light); list-style:none;">
                            <i class="fas fa-flag"></i> Report
                        </summary>
                        <form action="{{ route('reviews.report', $review) }}" method="POST" style="margin-top:0.45rem; display:flex; gap:0.4rem; flex-wrap:wrap;">
                            @csrf
                            <select name="reason" required style="width:auto; padding:0.3rem 0.5rem; font-size:0.78rem;">
                                <option value="Spam or misleading">Spam or misleading</option>
                                <option value="Offensive language">Offensive language</option>
                                <option value="Inaccurate product claim">Inaccurate claim</option>
                            </select>
                            <button type="submit" class="btn-danger" style="padding:0.3rem 0.65rem; font-size:0.75rem;">Submit</button>
                        </form>
                    </details>
                </div>

                @if($review->title)
                    <h4 style="margin-top:0.65rem; font-size:0.98rem;">{{ $review->title }}</h4>
                @endif
                <p style="margin-top:0.35rem; color:var(--text-mid); line-height:1.65;">{{ $review->comment }}</p>

                @if(count($review->photo_urls) > 0)
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap; margin-top:0.75rem;">
                        @foreach($review->photo_urls as $photoUrl)
                            <img src="{{ $photoUrl }}" alt="Customer review photo" style="width:78px; height:78px; object-fit:cover; border-radius:10px; border:1px solid rgba(255,255,255,0.14);">
                        @endforeach
                    </div>
                @endif
            </article>
        @empty
            <p style="color:var(--text-light);">No verified reviews yet for this product.</p>
        @endforelse
    </div>
</section>

<style>
    .reviews-overview-grid {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 1.5rem;
        align-items: center;
        padding: 1.15rem;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .rating-summary-box { text-align: center; }
    .rating-big { font-size: 2.5rem; font-weight: 800; color: #ffffff; line-height: 1; }
    .rating-bars { display: grid; gap: 0.45rem; }
    .rating-bar-row {
        display: grid;
        grid-template-columns: 44px 1fr 34px;
        gap: 0.65rem;
        align-items: center;
        font-size: 0.82rem;
    }
    .rating-track {
        height: 8px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.08);
        overflow: hidden;
    }
    .rating-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981, #34d399);
        border-radius: 999px;
    }
    .review-form-box {
        margin-top: 1.35rem;
        padding: 1.25rem;
        border-radius: 14px;
        background: rgba(16, 185, 129, 0.07);
        border: 1px solid rgba(16, 185, 129, 0.25);
    }
    .review-card {
        padding: 1.15rem;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    @media (max-width: 680px) {
        .reviews-overview-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- Related Products -->
@if(isset($related) && $related->count() > 0)
    <section style="margin-top: 3rem;">
        <h2 class="related-title">Related Products</h2>
        <div class="product-grid">
            @foreach($related as $item)
                @include('partials.product-card', ['product' => $item, 'staggerIndex' => $loop->index % 4])
            @endforeach
        </div>
    </section>
@endif

<!-- Recently Viewed Products -->
@if(isset($recentlyViewed) && $recentlyViewed->count() > 0)
    <section style="margin-top: 3rem;">
        <h2 class="related-title">Recently Viewed</h2>
        <div class="product-grid">
            @foreach($recentlyViewed as $item)
                @include('partials.product-card', ['product' => $item, 'staggerIndex' => $loop->index % 4])
            @endforeach
        </div>
    </section>
@endif

<!-- Image Lightbox Modal -->
<div id="imageLightbox" class="lightbox-modal" aria-hidden="true">
    <button type="button" id="closeLightbox" class="lightbox-close" aria-label="Close zoom">&times;</button>
    <img id="lightboxImage" src="{{ $galleryUrls[0] }}" alt="{{ $product->name }}">
</div>

<style>
    .product-detail-grid {
        display: grid;
        grid-template-columns: 1fr 1.1fr;
        gap: 2.25rem;
        align-items: start;
    }
    .product-image-container {
        position: relative;
        border-radius: var(--radius-xl);
        overflow: hidden;
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        aspect-ratio: 4 / 3;
        cursor: zoom-in;
    }
    .product-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.25s ease;
    }
    .product-image-container.zooming img {
        transform: scale(1.75);
    }
    .zoom-hint {
        position: absolute;
        bottom: 12px;
        right: 12px;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        background: rgba(4, 11, 8, 0.78);
        border: 1px solid rgba(16, 185, 129, 0.35);
        font-size: 0.75rem;
        color: var(--text-mid);
        pointer-events: none;
    }
    .gallery-thumbs {
        display: flex;
        gap: 0.65rem;
        margin-top: 0.85rem;
        flex-wrap: wrap;
    }
    .gallery-thumb-btn {
        width: 72px;
        height: 58px;
        border-radius: 10px;
        overflow: hidden;
        border: 2px solid rgba(255, 255, 255, 0.14);
        background: transparent;
        padding: 0;
        cursor: pointer;
        transition: border-color 0.2s ease, transform 0.2s ease;
    }
    .gallery-thumb-btn.active,
    .gallery-thumb-btn:hover {
        border-color: var(--emerald-bright);
        transform: translateY(-2px);
    }
    .gallery-thumb-btn img { width: 100%; height: 100%; object-fit: cover; }
    .product-info-section {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-xl);
        padding: 2rem;
    }
    .product-category-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.3rem 0.8rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(52, 211, 153, 0.35);
        color: var(--emerald-bright);
    }
    .product-title { font-size: clamp(1.5rem, 3vw, 2.15rem); font-weight: 800; margin-bottom: 0.65rem; }
    .product-price { font-size: 1.75rem; font-weight: 800; color: #38bdf8; margin-bottom: 1rem; }
    .product-description { color: var(--text-mid); margin-bottom: 1.35rem; line-height: 1.7; }
    .variant-pills { display: flex; flex-wrap: wrap; gap: 0.6rem; }
    .variant-pill {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        padding: 0.55rem 0.95rem;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: var(--text-dark);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .variant-pill small { color: var(--emerald-bright); font-weight: 700; }
    .variant-pill.active,
    .variant-pill:hover {
        background: rgba(16, 185, 129, 0.16);
        border-color: var(--emerald-bright);
    }
    .meta-box {
        padding: 1rem 1.25rem;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 1.35rem;
        display: grid;
        gap: 0.5rem;
    }
    .meta-row { display: flex; justify-content: space-between; gap: 1rem; font-size: 0.9rem; }
    .meta-label { color: var(--text-light); font-weight: 600; }
    .quantity-section { display: flex; align-items: center; gap: 0.6rem; flex-wrap: wrap; }
    .qty-btn {
        width: 38px; height: 38px; border-radius: 10px;
        border: 1px solid var(--glass-border); background: rgba(255, 255, 255, 0.06);
        color: var(--text-dark); font-weight: 700; cursor: pointer;
    }
    .qty-input { width: 70px !important; text-align: center; }
    .service-info {
        margin-top: 1.5rem;
        padding-top: 1.25rem;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        display: grid;
        gap: 0.45rem;
        color: var(--text-mid);
        font-size: 0.88rem;
    }
    .service-info i { color: var(--emerald-bright); width: 20px; }
    .specs-table-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 0.75rem;
    }
    .spec-item {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.75rem 1rem;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.07);
    }
    .spec-item-label { color: var(--text-light); font-size: 0.86rem; font-weight: 600; }
    .spec-item-value { color: var(--text-dark); font-size: 0.88rem; font-weight: 700; text-align: right; }
    .related-title { font-size: 1.5rem; font-weight: 800; margin-bottom: 1.25rem; }
    .lightbox-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 3000;
        background: rgba(2, 8, 5, 0.92);
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
    }
    .lightbox-modal.open { display: flex; }
    .lightbox-modal img { max-width: 92vw; max-height: 88vh; border-radius: 16px; object-fit: contain; }
    .lightbox-close {
        position: absolute; top: 20px; right: 24px;
        background: rgba(255, 255, 255, 0.12); border: none; color: #fff;
        width: 42px; height: 42px; border-radius: 50%; font-size: 1.5rem; cursor: pointer;
    }
    @media (max-width: 900px) {
        .product-detail-grid { grid-template-columns: 1fr; }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const qtyInput = document.getElementById('qty');
    let maxQty = qtyInput ? (parseInt(qtyInput.getAttribute('max')) || 999) : 0;

    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!qtyInput) return;
            const delta = parseInt(this.getAttribute('data-delta')) || 0;
            let val = (parseInt(qtyInput.value) || 1) + delta;
            val = Math.max(1, Math.min(maxQty, val));
            qtyInput.value = val;
        });
    });

    // Gallery thumbnail switching & zoom
    const zoomBox = document.getElementById('mainImageZoomBox');
    const mainImg = document.getElementById('mainProductImage');
    const lightbox = document.getElementById('imageLightbox');
    const lightboxImg = document.getElementById('lightboxImage');

    document.querySelectorAll('.gallery-thumb-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.gallery-thumb-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const src = this.getAttribute('data-image');
            if (mainImg) mainImg.src = src;
            if (lightboxImg) lightboxImg.src = src;
        });
    });

    if (zoomBox && mainImg) {
        zoomBox.addEventListener('mousemove', function(e) {
            if (window.innerWidth < 768) return;
            const rect = zoomBox.getBoundingClientRect();
            const x = ((e.clientX - rect.left) / rect.width) * 100;
            const y = ((e.clientY - rect.top) / rect.height) * 100;
            mainImg.style.transformOrigin = `${x}% ${y}%`;
            zoomBox.classList.add('zooming');
        });
        zoomBox.addEventListener('mouseleave', function() {
            zoomBox.classList.remove('zooming');
        });
        zoomBox.addEventListener('click', function() {
            if (lightbox && lightboxImg) {
                lightboxImg.src = mainImg.src;
                lightbox.classList.add('open');
            }
        });
    }

    document.getElementById('closeLightbox')?.addEventListener('click', () => lightbox?.classList.remove('open'));
    lightbox?.addEventListener('click', function(e) {
        if (e.target === lightbox) lightbox.classList.remove('open');
    });

    // Variant selection
    document.querySelectorAll('.variant-pill').forEach(pill => {
        pill.addEventListener('click', function() {
            document.querySelectorAll('.variant-pill').forEach(p => p.classList.remove('active'));
            this.classList.add('active');

            const vId = this.getAttribute('data-variant-id');
            const vPrice = parseFloat(this.getAttribute('data-price')) || 0;
            const vStock = parseInt(this.getAttribute('data-stock')) || 0;
            const vSku = this.getAttribute('data-sku');

            const hiddenVariant = document.getElementById('selectedVariantId');
            if (hiddenVariant) hiddenVariant.value = vId;

            const priceEl = document.getElementById('displayPrice');
            if (priceEl) priceEl.textContent = 'TShs ' + Math.round(vPrice).toLocaleString();

            const skuEl = document.getElementById('displaySku');
            if (skuEl && vSku) skuEl.textContent = vSku;

            maxQty = vStock;
            if (qtyInput) {
                qtyInput.max = vStock;
                if (parseInt(qtyInput.value) > vStock) qtyInput.value = Math.max(1, vStock);
            }
        });
    });
});
</script>
@endsection
