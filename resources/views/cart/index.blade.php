@extends('layouts.app')

@section('title', 'Shopping Cart - Taigon Investments')
@section('meta_description', 'View and manage your shopping cart at Taigon Investments')

@section('content')
<div class="cart-page">
    <div class="cart-header">
        <h1><i class="fas fa-shopping-cart"></i> Shopping Cart</h1>
        <p>Review your items before checkout</p>
    </div>

    @if(isset($cartItems) && $cartItems->count() > 0)
        <div class="cart-content">
            <!-- Cart Items -->
            <div class="cart-items-section">
                <!-- Desktop Header -->
                <div class="cart-items-header">
                    <div>Product</div>
                    <div>Price</div>
                    <div>Quantity</div>
                    <div>Subtotal</div>
                    <div></div>
                </div>

                <!-- Cart Items -->
                @foreach($cartItems as $item)
                    <div class="cart-item" data-id="{{ $item->id }}">
                        <div class="cart-item-product">
                            <div class="cart-item-image">
                                <img class="lazy"
                                     src="{{ asset('images/placeholder.svg') }}"
                                     data-src="{{ $item->product->image_url }}"
                                     alt="{{ $item->product->name }}"
                                     data-fallback="{{ asset('images/placeholder.svg') }}"
                                     onerror="this.src = this.dataset.fallback">
                            </div>
                            <div class="cart-item-info">
                                <h3>
                                    <a href="{{ route('products.show', $item->product) }}">
                                        {{ $item->product->name }}
                                    </a>
                                </h3>
                                @if($item->variant)
                                    <span style="display:block; font-size:0.78rem; color: var(--emerald-bright); margin-bottom:0.2rem;">
                                        <i class="fas fa-sliders-h"></i> {{ $item->variant->name }}
                                    </span>
                                @endif
                                <span class="cart-item-category">
                                    <i class="fas fa-folder"></i> {{ $item->product->category }}
                                </span>
                                @if($item->product->quantity < $item->quantity)
                                    <span class="stock-warning">
                                        <i class="fas fa-exclamation-triangle"></i> Only {{ $item->product->quantity }} in stock
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="cart-item-price">
                            TShs {{ number_format($item->unit_price, 0) }}
                        </div>

                        <div class="cart-item-quantity">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="qty-form" data-max="{{ $item->variant ? $item->variant->stock_quantity : $item->product->quantity }}">
                                @csrf
                                @method('PUT')
                                <button type="button" class="qty-btn qty-minus">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" name="quantity" value="{{ $item->quantity }}"
                                       min="1" max="{{ $item->variant ? $item->variant->stock_quantity : $item->product->quantity }}"
                                       class="qty-input">
                                <button type="button" class="qty-btn qty-plus">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </form>
                        </div>

                        <div class="cart-item-subtotal">
                            TShs {{ number_format($item->quantity * $item->unit_price, 0) }}
                        </div>

                        <div class="cart-item-actions">
                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="remove-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cart-item-remove" onclick="return confirm('Remove this item from your cart?')">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach

                <!-- Cart Actions -->
                <div class="cart-actions">
                    <a href="{{ route('products.index') }}" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST" class="clear-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger" onclick="return confirm('Clear all items from your cart?')">
                            <i class="fas fa-trash"></i> Clear Cart
                        </button>
                    </form>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="summary-card">
                <div class="summary-header">
                    <i class="fas fa-receipt"></i> Order Summary
                </div>
                <div class="summary-body">
                    @php
                        $cartSubtotal = $summary['subtotal'] ?? $total;
                        $cartDiscount = $summary['discount'] ?? 0;
                        $appliedPromo = $summary['promotion'] ?? null;
                    @endphp
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>TShs {{ number_format($cartSubtotal, 0) }}</span>
                    </div>

                    @if($cartDiscount > 0 && $appliedPromo)
                        <div class="summary-row discount">
                            <span>Coupon ({{ $appliedPromo->code }})</span>
                            <span>-TShs {{ number_format($cartDiscount, 0) }}</span>
                        </div>
                    @endif

                    <div class="summary-row">
                        <span>Delivery Fee</span>
                        <span class="free-delivery">Free</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>TShs {{ number_format($total, 0) }}</span>
                    </div>

                    @auth
                        <div style="margin: 1rem 0; padding-top: 1rem; border-top: 1px solid rgba(255,255,255,0.08);">
                            @if($appliedPromo)
                                <form action="{{ route('cart.coupon.remove') }}" method="POST" style="display:flex; justify-content:space-between; align-items:center; gap:0.5rem;">
                                    @csrf @method('DELETE')
                                    <span style="font-size:0.82rem; color:var(--emerald-bright);">
                                        <i class="fas fa-ticket-alt"></i> {{ $appliedPromo->code }} applied
                                    </span>
                                    <button type="submit" class="btn-danger" style="padding:0.35rem 0.75rem; font-size:0.75rem;">Remove</button>
                                </form>
                            @else
                                <form action="{{ route('cart.coupon.apply') }}" method="POST" style="display:flex; gap:0.5rem;">
                                    @csrf
                                    <input type="text" name="coupon_code" placeholder="Coupon code" required style="flex:1; padding:0.5rem 0.75rem;">
                                    <button type="submit" class="btn-secondary" style="padding:0.5rem 0.9rem; font-size:0.82rem;">Apply</button>
                                </form>
                            @endif
                        </div>
                    @endauth

                    <a href="{{ route('customer.orders.create') }}" class="btn-primary checkout-btn">
                        <i class="fas fa-arrow-right"></i> Proceed to Checkout
                    </a>

                    <div class="secure-checkout">
                        <i class="fas fa-lock"></i> Secure Checkout
                        <span class="payment-icons">
                            <i class="fas fa-credit-card"></i>
                            <i class="fas fa-money-bill-wave"></i>
                            <i class="fab fa-google-pay"></i>
                            <i class="fab fa-apple-pay"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty Cart -->
        <div class="empty-cart">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3>Your cart is empty</h3>
            <p>Looks like you haven't added any IT equipment to your cart yet.</p>
            <div class="empty-cart-actions">
                <a href="{{ route('products.index') }}" class="btn-primary">
                    <i class="fas fa-shop"></i> Start Shopping
                </a>
                <a href="{{ route('products.index', ['category' => 'Laptops']) }}" class="btn-secondary">
                    <i class="fas fa-laptop"></i> Browse Laptops
                </a>
            </div>
            <div class="popular-categories">
                <span>Popular Categories:</span>
                <a href="{{ route('products.index', ['category' => 'Laptops - Dell']) }}">Dell</a>
                <a href="{{ route('products.index', ['category' => 'Laptops - HP']) }}">HP</a>
                <a href="{{ route('products.index', ['category' => 'Printers & Scanners']) }}">Printers</a>
                <a href="{{ route('products.index', ['category' => 'CCTV Cameras']) }}">CCTV</a>
            </div>
        </div>
    @endif
</div>

<style>
    /* ============================================================
       CART PAGE STYLES
       ============================================================ */
    .cart-page {
        padding: 1rem 0 3rem;
    }

    .cart-header {
        margin-bottom: 2rem;
    }

    .cart-header h1 {
        font-size: 1.8rem;
        font-weight: 700;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .cart-header p {
        color: var(--text-mid);
        font-size: 0.95rem;
    }

    /* Cart Content */
    .cart-content {
        display: grid;
        grid-template-columns: 1fr 380px;
        gap: 2rem;
    }

    /* ============================================================
       CART ITEMS SECTION
       ============================================================ */
    .cart-items-section {
        background: var(--glass-bg);
        backdrop-filter: blur(18px);
        border-radius: var(--radius-xl);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        box-shadow: var(--shadow-glass);
    }

    .cart-items-header {
        display: grid;
        grid-template-columns: 3fr 1fr 1.5fr 1.2fr 0.5fr;
        background: var(--surface-muted);
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--text-mid);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Cart Item */
    .cart-item {
        display: grid;
        grid-template-columns: 3fr 1fr 1.5fr 1.2fr 0.5fr;
        align-items: center;
        padding: 1.2rem 1.5rem;
        border-bottom: 1px solid var(--border);
        transition: background 0.2s;
    }

    .cart-item:hover {
        background: var(--surface-muted);
    }

    .cart-item:last-child {
        border-bottom: none;
    }

    .cart-item-product {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .cart-item-image {
        width: 80px;
        height: 80px;
        background: rgba(15, 23, 42, 0.72);
        border: 1px solid rgba(148, 163, 184, 0.2);
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }

    .cart-item-image img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
        transition: transform 0.3s;
    }

    .cart-item:hover .cart-item-image img {
        transform: scale(1.05);
    }

    .cart-item-info h3 {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .cart-item-info h3 a {
        color: var(--text-dark);
        text-decoration: none;
        transition: color 0.2s;
    }

    .cart-item-info h3 a:hover {
        color: var(--primary);
    }

    .cart-item-category {
        font-size: 0.7rem;
        color: var(--primary);
    }

    .stock-warning {
        display: block;
        font-size: 0.7rem;
        color: var(--danger);
        margin-top: 0.25rem;
    }

    .cart-item-price {
        font-weight: 600;
        color: var(--text-dark);
    }

    /* Quantity */
    .cart-item-quantity {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-form {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--surface-muted);
        border-radius: var(--radius-md);
        padding: 0.2rem;
        border: 1px solid var(--border);
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        background: rgba(255, 255, 255, 0.09);
        border: none;
        border-radius: var(--radius-sm);
        cursor: pointer;
        font-size: 0.8rem;
        color: #f8fafc;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .qty-btn:hover {
        background: var(--primary);
        color: white;
    }

    .qty-btn:active {
        transform: scale(0.95);
    }

    .qty-input {
        width: 50px;
        height: 32px;
        text-align: center;
        border: none;
        background: transparent;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-dark);
        padding: 0;
         appearance: textfield;
        -moz-appearance: textfield;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .qty-input:focus {
        outline: none;
    }

    /* Subtotal */
    .cart-item-subtotal {
        font-weight: 700;
        color: var(--emerald-bright);
        font-size: 1.05rem;
    }

    /* Remove Button */
    .cart-item-actions {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .cart-item-remove {
        color: var(--text-light);
        background: none;
        border: none;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.2s;
        padding: 0.5rem;
        border-radius: 50%;
    }

    .cart-item-remove:hover {
        color: var(--danger);
        background: rgba(239, 68, 68, 0.1);
        transform: scale(1.1);
    }

    /* Cart Actions */
    .cart-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        background: var(--surface-muted);
        border-top: 1px solid var(--border);
        flex-wrap: wrap;
        gap: 1rem;
    }

    .clear-form {
        display: inline;
    }

    /* ============================================================
       ORDER SUMMARY
       ============================================================ */
    .summary-card {
        background: var(--glass-bg);
        backdrop-filter: blur(18px);
        border-radius: var(--radius-xl);
        border: 1px solid var(--glass-border);
        overflow: hidden;
        box-shadow: var(--shadow-glass);
        height: fit-content;
        position: sticky;
        top: 100px;
    }

    .summary-header {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        padding: 1rem 1.5rem;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .summary-body {
        padding: 1.5rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid var(--border);
        font-size: 0.95rem;
    }

    .summary-row.discount {
        color: var(--success);
        border-bottom: none;
    }

    .discount-badge {
        background: var(--success);
        color: white;
        font-size: 0.65rem;
        padding: 0.2rem 0.6rem;
        border-radius: 2rem;
        font-weight: 600;
    }

    .free-delivery {
        color: var(--success);
        font-weight: 600;
    }

    .summary-row.total {
        border-bottom: none;
        padding-top: 1rem;
        margin-top: 0.5rem;
        font-weight: 800;
        font-size: 1.2rem;
        color: var(--emerald-bright);
        border-top: 2px solid var(--border);
    }

    .checkout-btn {
        width: 100%;
        justify-content: center;
        margin-top: 1rem;
        padding: 1rem;
        font-size: 1rem;
        background: linear-gradient(135deg, var(--success), #059669);
    }

    .checkout-btn:hover {
        box-shadow: 0 10px 20px var(--success-glow);
    }

    .secure-checkout {
        text-align: center;
        margin-top: 1rem;
        font-size: 0.8rem;
        color: var(--text-mid);
        padding-top: 1rem;
        border-top: 1px solid var(--border);
    }

    .secure-checkout i {
        color: var(--success);
    }

    .payment-icons {
        display: inline-flex;
        gap: 0.5rem;
        margin-left: 0.5rem;
        color: var(--text-light);
        font-size: 1rem;
    }

    /* ============================================================
       EMPTY CART
       ============================================================ */
    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
        background: var(--glass-bg);
        backdrop-filter: blur(18px);
        border-radius: var(--radius-xl);
        border: 1px solid var(--glass-border);
        box-shadow: var(--shadow-glass);
        max-width: 600px;
        margin: 0 auto;
    }

    .empty-cart-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--surface-muted), var(--border));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .empty-cart-icon i {
        font-size: 3.5rem;
        color: var(--text-light);
    }

    .empty-cart h3 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        color: var(--text-dark);
    }

    .empty-cart p {
        color: var(--text-mid);
        margin-bottom: 1.5rem;
        font-size: 1rem;
    }

    .empty-cart-actions {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
        margin-bottom: 2rem;
    }

    .popular-categories {
        font-size: 0.85rem;
        color: var(--text-mid);
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        justify-content: center;
        align-items: center;
    }

    .popular-categories span {
        font-weight: 600;
        color: var(--text-dark);
    }

    .popular-categories a {
        color: var(--emerald-bright);
        text-decoration: none;
        padding: 0.25rem 0.85rem;
        border-radius: 2rem;
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(16, 185, 129, 0.3);
        transition: all 0.2s;
    }

    .popular-categories a:hover {
        background: var(--primary);
        color: white;
    }

    /* ============================================================
       RECOMMENDED SECTION
       ============================================================ */
    .recommended-section {
        margin-top: 3rem;
    }

    .recommended-title {
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: var(--text-dark);
    }

    .recommended-title i {
        color: var(--accent);
    }

    .recommended-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1.5rem;
    }

    /* ============================================================
       RESPONSIVE
       ============================================================ */
    @media (max-width: 1024px) {
        .cart-content {
            grid-template-columns: 1fr 340px;
            gap: 1.5rem;
        }
    }

    @media (max-width: 900px) {
        .cart-content {
            grid-template-columns: 1fr;
        }

        .summary-card {
            position: static;
            margin-top: 1.5rem;
        }

        .cart-items-header {
            display: none;
        }

        .cart-item {
            grid-template-columns: 1fr;
            gap: 0.75rem;
            position: relative;
            padding: 1.5rem;
        }

        .cart-item-product {
            justify-content: flex-start;
            padding-right: 2.5rem;
        }

        .cart-item-image {
            width: 60px;
            height: 60px;
        }

        .cart-item-price::before {
            content: "Price: ";
            font-weight: 600;
            color: var(--text-mid);
        }

        .cart-item-quantity::before {
            content: "Quantity: ";
            font-weight: 600;
            color: var(--text-mid);
        }

        .cart-item-subtotal::before {
            content: "Subtotal: ";
            font-weight: 600;
            color: var(--text-mid);
        }

        .cart-item-price,
        .cart-item-quantity,
        .cart-item-subtotal {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-left: 0;
            border-bottom: 1px solid var(--border);
            padding-bottom: 0.5rem;
        }

        .cart-item-quantity {
            justify-content: space-between;
        }

        .cart-item-quantity .qty-form {
            margin: 0;
        }

        .cart-item-subtotal {
            border-bottom: none;
            padding-bottom: 0;
        }

        .cart-item-actions {
            position: absolute;
            right: 0.5rem;
            top: 0.5rem;
        }

        .cart-item-remove {
            font-size: 1rem;
            padding: 0.3rem;
        }

        .cart-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .cart-actions a,
        .cart-actions button {
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .cart-header h1 {
            font-size: 1.4rem;
        }

        .empty-cart {
            padding: 2rem 1rem;
        }

        .empty-cart-icon {
            width: 70px;
            height: 70px;
        }

        .empty-cart-icon i {
            font-size: 2.5rem;
        }

        .empty-cart h3 {
            font-size: 1.2rem;
        }

        .recommended-grid {
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        }
    }

    @media (max-width: 480px) {
        .cart-item-product {
            flex-direction: column;
            text-align: center;
            padding-right: 0;
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
        }

        .cart-item-info {
            text-align: center;
        }

        .cart-item-quantity {
            justify-content: center;
        }

        .cart-item-price,
        .cart-item-quantity,
        .cart-item-subtotal {
            justify-content: center;
            flex-wrap: wrap;
        }

        .empty-cart-actions {
            flex-direction: column;
        }

        .empty-cart-actions a {
            width: 100%;
            justify-content: center;
        }

        .popular-categories {
            flex-direction: column;
            gap: 0.5rem;
        }
    }

    /* ============================================================
       LAZY LOADING
       ============================================================ */
    .lazy {
        opacity: 0;
        transition: opacity 0.3s;
    }

    .lazy.loaded {
        opacity: 1;
    }

    /* ============================================================
       ALERTS
       ============================================================ */
    .alert {
        padding: 1rem;
        border-radius: var(--radius-md);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid var(--success);
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid var(--danger);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Lazy load images
        var lazyImages = document.querySelectorAll('.lazy');
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        var img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });
            lazyImages.forEach(function(img) {
                observer.observe(img);
            });
        } else {
            lazyImages.forEach(function(img) {
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                img.classList.add('loaded');
            });
        }

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(function(el) {
            setTimeout(function() {
                el.style.transition = 'opacity 0.5s';
                el.style.opacity = '0';
                setTimeout(function() {
                    el.style.display = 'none';
                }, 500);
            }, 5000);
        });

        // Quantity update
        document.querySelectorAll('.qty-form').forEach(function(form) {
            var input = form.querySelector('.qty-input');
            var maxStock = parseInt(form.dataset.max) || 999;

            var minusBtn = form.querySelector('.qty-minus');
            if (minusBtn) {
                minusBtn.addEventListener('click', function() {
                    var val = parseInt(input.value) || 1;
                    val = Math.max(1, val - 1);
                    input.value = val;
                    form.submit();
                });
            }

            var plusBtn = form.querySelector('.qty-plus');
            if (plusBtn) {
                plusBtn.addEventListener('click', function() {
                    var val = parseInt(input.value) || 1;
                    val = Math.min(maxStock, val + 1);
                    input.value = val;
                    form.submit();
                });
            }

            input.addEventListener('change', function() {
                var val = parseInt(this.value) || 1;
                val = Math.max(1, Math.min(maxStock, val));
                this.value = val;
                form.submit();
            });
        });
    });
</script>
@endsection
