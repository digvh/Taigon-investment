@extends('layouts.app')

@section('title', 'Taigon Investments - IT Hardware, Laptops, CCTV & Networking Store Arusha, Tanzania')
@section('meta_description', 'Shop genuine Dell, HP, Lenovo & Apple MacBook laptops, desktops, printers, Hikvision CCTV cameras, Ubiquiti/TP-Link networking gear, spare parts & IT repair services in Arusha, Tanzania.')
@section('meta_keywords', 'Taigon Investments, IT hardware Arusha Tanzania, laptops Tanzania, Dell HP Lenovo MacBook Arusha, CCTV cameras Tanzania, MikroTik Ubiquiti TP-Link routers, printers scanners spare parts')
@section('canonical_url', route('home'))

@php
    $sliderItems = (isset($showcaseProducts) && $showcaseProducts->count() > 0)
        ? $showcaseProducts
        : ($featuredProducts ?? collect());
@endphp

@push('structured_data')
@php
    $homeItemList = [];
    foreach ($sliderItems as $idx => $item) {
        $homeItemList[] = [
            '@type' => 'ListItem',
            'position' => $idx + 1,
            'url' => route('products.show', $item),
            'name' => $item->name,
        ];
    }
    $homeSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'ItemList',
        'name' => 'Taigon Investments Featured IT Hardware & Electronics',
        'itemListElement' => $homeItemList,
    ];
@endphp
<script type="application/ld+json">{!! json_encode($homeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
<style>
    .hero-glass {
        position: relative;
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        align-items: center;
        gap: 2.5rem;
        padding: 3.25rem;
        border-radius: 28px;
        background: linear-gradient(135deg, rgba(10, 26, 20, 0.82) 0%, rgba(6, 17, 13, 0.72) 100%);
        backdrop-filter: blur(22px) saturate(160%);
        -webkit-backdrop-filter: blur(22px) saturate(160%);
        border: 1px solid rgba(16, 185, 129, 0.28);
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        overflow: hidden;
        margin-bottom: 2.5rem;
    }
    .hero-glass::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 15% 25%, rgba(16, 185, 129, 0.18) 0%, transparent 52%),
                    radial-gradient(circle at 85% 80%, rgba(56, 189, 248, 0.12) 0%, transparent 45%);
        pointer-events: none;
    }
    .hero-copy {
        position: relative;
        z-index: 1;
    }
    .hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.95rem;
        border-radius: 999px;
        background: rgba(16, 185, 129, 0.14);
        border: 1px solid rgba(52, 211, 153, 0.35);
        color: #6ee7b7;
        font-size: 0.82rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
    }
    .hero-copy h1 {
        font-size: clamp(2.1rem, 4vw, 3.25rem);
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -0.03em;
        margin-bottom: 1.1rem;
        background: linear-gradient(135deg, #ffffff 0%, #a7f3d0 55%, #38bdf8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .hero-copy p {
        font-size: 1.06rem;
        color: #cbd5e1;
        max-width: 540px;
        margin-bottom: 2rem;
    }
    .hero-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .hero-visual {
        position: relative;
        z-index: 1;
        border-radius: 22px;
        overflow: hidden;
        border: 1px solid rgba(52, 211, 153, 0.32);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.65), 0 0 40px rgba(16, 185, 129, 0.18);
        aspect-ratio: 4 / 3;
    }
    .hero-visual img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .hero-visual-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 50%, rgba(4, 11, 8, 0.78) 100%);
        display: flex;
        align-items: flex-end;
        padding: 1.25rem;
    }
    .hero-visual-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        background: rgba(7, 20, 15, 0.75);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(16, 185, 129, 0.35);
        color: #e2e8f0;
        font-size: 0.82rem;
        font-weight: 600;
    }

    /* Stats */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 190px), 1fr));
        gap: 1.25rem;
        margin-bottom: 3rem;
    }
    .stat-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: 18px;
        padding: 1.5rem;
        text-align: center;
        box-shadow: var(--shadow-glass);
        transition: transform 0.25s ease, border-color 0.25s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        border-color: var(--emerald-bright);
    }
    .stat-card i {
        font-size: 2rem;
        color: var(--emerald-bright);
        margin-bottom: 0.6rem;
    }
    .stat-card .number {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
    }
    .stat-card .label {
        font-size: 0.88rem;
        color: var(--text-light);
    }

    /* Sections */
    .section {
        margin: 3.5rem 0;
    }
    .section-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.75rem;
    }
    .section-header h2 {
        font-size: 1.85rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ffffff 0%, #34d399 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .section-header p {
        color: var(--text-light);
        font-size: 0.95rem;
        margin-top: 0.25rem;
    }

    /* Categories */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 210px), 1fr));
        gap: 1rem;
    }
    .category-tile {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 1.1rem 1.25rem;
        background: var(--glass-bg);
        backdrop-filter: blur(14px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        transition: all 0.25s ease;
    }
    .category-tile:hover {
        transform: translateY(-3px);
        border-color: var(--emerald-bright);
        background: rgba(16, 185, 129, 0.12);
    }
    .category-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(16, 185, 129, 0.16);
        border: 1px solid rgba(16, 185, 129, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--emerald-bright);
        font-size: 1.15rem;
        flex-shrink: 0;
        transition: transform 0.25s ease, background-color 0.25s ease;
    }
    .category-tile:hover .category-icon {
        transform: translateY(-2px) scale(1.06);
        background: rgba(16, 185, 129, 0.25);
    }
    .category-tile h3 {
        font-size: 0.95rem;
        font-weight: 700;
        color: #f8fafc;
    }
    .category-tile span {
        font-size: 0.78rem;
        color: var(--text-light);
    }

    /* Services */
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 250px), 1fr));
        gap: 1.35rem;
    }
    .service-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        padding: 1.75rem;
        box-shadow: var(--shadow-glass);
        transition: transform 0.25s ease, border-color 0.25s ease;
    }
    .service-card:hover {
        transform: translateY(-4px);
        border-color: var(--emerald-bright);
    }
    .service-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.22), rgba(56, 189, 248, 0.16));
        border: 1px solid rgba(52, 211, 153, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--emerald-bright);
        font-size: 1.35rem;
        margin-bottom: 1.1rem;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .service-card:hover .service-icon {
        transform: translateY(-3px) scale(1.06);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.25);
    }
    @keyframes tgHeroFadeUp {
        from { opacity: 0; transform: translateY(16px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes tgHeroVisualReveal {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }
    html.tg-anim-ready .hero-pill {
        animation: tgHeroFadeUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
    }
    html.tg-anim-ready .hero-copy h1 {
        animation: tgHeroFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.15s both;
    }
    html.tg-anim-ready .hero-copy p {
        animation: tgHeroFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.26s both;
    }
    html.tg-anim-ready .hero-buttons {
        animation: tgHeroFadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) 0.36s both;
    }
    html.tg-anim-ready .hero-visual {
        animation: tgHeroVisualReveal 0.7s cubic-bezier(0.22, 1, 0.36, 1) 0.22s both;
    }
    .service-card h3 {
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        color: #f8fafc;
    }
    .service-card p {
        font-size: 0.9rem;
        color: var(--text-light);
    }

    @media (max-width: 960px) {
        .hero-glass {
            grid-template-columns: 1fr;
            padding: 2rem 1.5rem;
            gap: 1.75rem;
        }
    }

    @media (max-width: 640px) {
        .hero-glass {
            padding: 1.4rem 1.1rem;
            border-radius: 20px;
            margin-bottom: 1.75rem;
        }
        .hero-copy h1 {
            font-size: 1.75rem;
        }
        .hero-copy p {
            font-size: 0.94rem;
            margin-bottom: 1.35rem;
        }
        .hero-buttons {
            flex-direction: column;
        }
        .hero-buttons a {
            width: 100%;
            justify-content: center;
        }
        .stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            padding: 1.05rem 0.75rem;
        }
        .stat-card .number {
            font-size: 1.5rem;
        }
        .categories-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
        }
        .category-tile {
            padding: 0.85rem 0.9rem;
            gap: 0.65rem;
        }
        .section {
            margin: 2.25rem 0;
        }
        .section-header h2 {
            font-size: 1.4rem;
        }
    }

    @media (max-width: 380px) {
        .categories-grid,
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Product Showcase Slider */
    .tg-slider-card {
        position: relative;
        background: linear-gradient(135deg, rgba(10, 26, 20, 0.88) 0%, rgba(6, 17, 13, 0.8) 100%);
        backdrop-filter: blur(18px);
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }
    .tg-slider-viewport {
        overflow: hidden;
        width: 100%;
    }
    .tg-slider-track {
        display: flex;
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        will-change: transform;
    }
    .tg-slide {
        flex: 0 0 100%;
        width: 100%;
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
        gap: 2rem;
        align-items: center;
        padding: 2.25rem 3.5rem;
    }
    .tg-slide-media {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.12);
        background: radial-gradient(circle at center, rgba(16, 185, 129, 0.14), rgba(4, 11, 8, 0.9));
        aspect-ratio: 4 / 3;
    }
    .tg-slide-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .tg-slide-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        padding: 0.32rem 0.8rem;
        border-radius: 999px;
        background: rgba(5, 15, 11, 0.82);
        border: 1px solid rgba(52, 211, 153, 0.45);
        color: #6ee7b7;
        font-size: 0.76rem;
        font-weight: 700;
    }
    .tg-slide-info {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .tg-slide-cat {
        color: var(--emerald-bright);
        font-size: 0.82rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .tg-slide-info h3 {
        font-size: clamp(1.35rem, 2.5vw, 2rem);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
    }
    .tg-slide-desc {
        color: var(--text-mid);
        font-size: 0.95rem;
        line-height: 1.55;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .tg-slide-price {
        display: flex;
        align-items: baseline;
        gap: 0.75rem;
        flex-wrap: wrap;
        font-size: 1.55rem;
        font-weight: 800;
        color: #38bdf8;
    }
    .tg-slide-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-top: 0.35rem;
    }
    .tg-slider-arrow {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 4;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid rgba(52, 211, 153, 0.45);
        background: rgba(5, 15, 11, 0.84);
        color: #f8fafc;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
    }
    .tg-slider-arrow:hover {
        background: var(--emerald);
        color: #03130d;
    }
    .tg-slider-prev { left: 12px; }
    .tg-slider-next { right: 12px; }
    .tg-slider-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        padding: 0 1rem 1.25rem;
    }
    .tg-slider-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        border: none;
        background: rgba(148, 163, 184, 0.38);
        cursor: pointer;
        transition: width 0.25s ease, background-color 0.25s ease;
        padding: 0;
    }
    .tg-slider-dot.active {
        width: 26px;
        background: var(--emerald-bright);
    }
    @media (max-width: 820px) {
        .tg-slide {
            grid-template-columns: 1fr;
            gap: 1.25rem;
            padding: 1.35rem 1.25rem;
        }
        .tg-slider-arrow {
            top: 32%;
            width: 36px;
            height: 36px;
        }
        .tg-slider-prev { left: 8px; }
        .tg-slider-next { right: 8px; }
    }
    @media (max-width: 480px) {
        .tg-slide {
            padding: 1rem;
        }
        .tg-slide-actions a,
        .tg-slide-actions button {
            flex: 1 1 100%;
            justify-content: center;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-glass">
    <div class="hero-copy">
        <div class="hero-pill">
            <i class="fas fa-bolt"></i>
            <span>Flexible Technology • Arusha, Tanzania</span>
        </div>
        <h1>Enterprise IT Hardware &amp; Smart Solutions</h1>
        <p>
            Discover genuine laptops, servers, CCTV surveillance, networking gear, and original spare parts—backed by fast delivery, warranty protection, and expert technical support.
        </p>
        <div class="hero-buttons">
            <a href="{{ route('products.index') }}" class="btn-primary">
                <i class="fas fa-shopping-bag"></i> Explore Catalog
            </a>
            <a href="{{ route('orders.track') }}" class="btn-secondary">
                <i class="fas fa-truck"></i> Track Your Order
            </a>
            <a href="{{ route('quotations.create') }}" class="btn-secondary">
                <i class="fas fa-headset"></i> Request Quote
            </a>
        </div>
    </div>

    <div class="hero-visual">
        <img src="{{ asset('images/hero-glass.jpg') }}" alt="Taigon Investments Glassmorphic Tech Showcase">
        <div class="hero-visual-overlay">
            <span class="hero-visual-tag">
                <i class="fas fa-shield-alt" style="color: #34d399;"></i>
                Genuine Hardware &bull; Local Warranty
            </span>
        </div>
    </div>
</section>

<!-- Live Storefront Stats -->
<section class="stats-grid">
    <div class="stat-card tg-reveal" style="--tg-stagger: 0;">
        <i class="fas fa-layer-group"></i>
        <div class="number" data-countup="{{ $stats['categories_count'] ?? 0 }}">{{ $stats['categories_count'] ?? 0 }}</div>
        <div class="label">Hardware Categories</div>
    </div>
    <div class="stat-card tg-reveal" style="--tg-stagger: 1;">
        <i class="fas fa-laptop-code"></i>
        <div class="number" data-countup="{{ $stats['products_count'] ?? 0 }}">{{ $stats['products_count'] ?? 0 }}</div>
        <div class="label">Active Products</div>
    </div>
    <div class="stat-card tg-reveal" style="--tg-stagger: 2;">
        <i class="fas fa-users"></i>
        <div class="number" data-countup="{{ $stats['customers_count'] ?? 0 }}" data-suffix="+">{{ $stats['customers_count'] ?? 0 }}+</div>
        <div class="label">Registered Clients</div>
    </div>
    <div class="stat-card tg-reveal" style="--tg-stagger: 3;">
        <i class="fas fa-check-double"></i>
        <div class="number" data-countup="{{ $stats['orders_count'] ?? 0 }}">{{ $stats['orders_count'] ?? 0 }}</div>
        <div class="label">Completed Deliveries</div>
    </div>
</section>

<!-- Categories -->
@if(isset($categories) && $categories->count() > 0)
<section class="section">
    <div class="section-header tg-reveal">
        <div>
            <h2>Browse by Category</h2>
            <p>Curated hardware and enterprise technology lines</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">
            View All <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="categories-grid">
        @foreach($categories as $cat)
            <a href="{{ route('products.category', $cat->seo_slug) }}" class="category-tile tg-reveal" style="--tg-stagger: {{ $loop->index % 4 }};">
                <div class="category-icon">
                    <i class="fas fa-microchip"></i>
                </div>
                <div>
                    <h3>{{ $cat->categories_name }}</h3>
                    <span>Explore items</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif

<!-- Product Showcase Slider -->
@if($sliderItems->count() > 0)
<section class="section">
    <div class="section-header tg-reveal">
        <div>
            <h2>Hardware Spotlight</h2>
            <p>Swipe or browse top IT hardware ready for delivery across Arusha &amp; Tanzania</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-secondary">
            Browse Full Store <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="tg-slider-card" id="tgProductSlider" aria-roledescription="carousel" aria-label="Featured Hardware Showcase">
        @if($sliderItems->count() > 1)
            <button type="button" class="tg-slider-arrow tg-slider-prev" id="tgSliderPrev" aria-label="Previous product">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button type="button" class="tg-slider-arrow tg-slider-next" id="tgSliderNext" aria-label="Next product">
                <i class="fas fa-chevron-right"></i>
            </button>
        @endif

        <div class="tg-slider-viewport">
            <div class="tg-slider-track" id="tgSliderTrack">
                @foreach($sliderItems as $sProd)
                    <article class="tg-slide">
                        <div class="tg-slide-media">
                            <a href="{{ route('products.show', $sProd) }}" style="display:block; width:100%; height:100%;">
                                <img src="{{ $sProd->image_url }}"
                                     alt="{{ $sProd->name }}{{ $sProd->brand ? ' - ' . $sProd->brand : '' }}"
                                     loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                            </a>
                            <span class="tg-slide-badge">
                                {{ $sProd->has_discount ? ('-' . $sProd->discount_percentage . '% OFF') : ($sProd->is_new_arrival ? 'New Arrival' : 'In Stock') }}
                            </span>
                        </div>
                        <div class="tg-slide-info">
                            <div class="tg-slide-cat">
                                <i class="fas fa-tag"></i> {{ $sProd->category_name }}{{ $sProd->brand ? ' • ' . $sProd->brand : '' }}
                            </div>
                            <h3><a href="{{ route('products.show', $sProd) }}">{{ $sProd->name }}</a></h3>
                            <p class="tg-slide-desc">{{ $sProd->description ?: 'Genuine enterprise-grade hardware backed by Taigon Investments warranty and Arusha workshop support.' }}</p>
                            <div class="tg-slide-price">
                                <span>TShs {{ number_format($sProd->promotional_price, 0) }}</span>
                                @if($sProd->promotional_price < (float) $sProd->price)
                                    <span style="font-size:0.98rem; color:var(--text-light); text-decoration:line-through; font-weight:500;">
                                        TShs {{ number_format($sProd->price, 0) }}
                                    </span>
                                @endif
                            </div>
                            <div class="tg-slide-actions">
                                <a href="{{ route('products.show', $sProd) }}" class="btn-primary">
                                    <i class="fas fa-eye"></i> View Product
                                </a>
                                <a href="https://wa.me/255740610143?text={{ rawurlencode('Hello Taigon Investments, I am interested in: ' . $sProd->name . ' - ' . route('products.show', $sProd)) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn-secondary"
                                   style="background:rgba(37,211,102,0.16); border-color:rgba(37,211,102,0.45); color:#86efac;">
                                    <i class="fab fa-whatsapp"></i> Order on WhatsApp
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        @if($sliderItems->count() > 1)
            <div class="tg-slider-dots" id="tgSliderDots" role="tablist" aria-label="Slide selector">
                @foreach($sliderItems as $idx => $sProd)
                    <button type="button"
                            class="tg-slider-dot {{ $idx === 0 ? 'active' : '' }}"
                            data-slide-index="{{ $idx }}"
                            aria-label="Show {{ $sProd->name }}">
                    </button>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif

<!-- Featured Products -->
<section class="section">
    <div class="section-header tg-reveal">
        <div>
            <h2>Featured Hardware</h2>
            <p>Latest laptops, printers, CCTV cameras, and genuine components in stock</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-primary">
            Shop All Products <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    @if(isset($featuredProducts) && $featuredProducts->count() > 0)
        <div class="product-grid">
            @foreach($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product, 'staggerIndex' => $loop->index % 4])
            @endforeach
        </div>
    @else
        <div class="glass-panel tg-reveal" style="padding: 2.5rem; text-align: center;">
            <p style="color: var(--text-light);">No featured products available yet. Check back soon!</p>
        </div>
    @endif
</section>

<!-- New Arrivals -->
@if(isset($newArrivals) && $newArrivals->count() > 0)
<section class="section">
    <div class="section-header tg-reveal">
        <div>
            <h2>New Arrivals</h2>
            <p>Freshly stocked enterprise IT hardware and accessories</p>
        </div>
        <a href="{{ route('products.index', ['collection' => 'new_arrivals']) }}" class="btn-secondary">
            View New Arrivals <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="product-grid">
        @foreach($newArrivals as $product)
            @include('partials.product-card', ['product' => $product, 'staggerIndex' => $loop->index % 4])
        @endforeach
    </div>
</section>
@endif

<!-- Best Sellers (Based on Real Orders) -->
@if(isset($bestSellers) && $bestSellers->count() > 0)
<section class="section">
    <div class="section-header tg-reveal">
        <div>
            <h2>Best Sellers</h2>
            <p>Most ordered hardware across Tanzania</p>
        </div>
        <a href="{{ route('products.index', ['collection' => 'best_sellers']) }}" class="btn-secondary">
            View Best Sellers <i class="fas fa-arrow-right"></i>
        </a>
    </div>
    <div class="product-grid">
        @foreach($bestSellers as $product)
            @include('partials.product-card', ['product' => $product, 'staggerIndex' => $loop->index % 4])
        @endforeach
    </div>
</section>
@endif

<!-- Recently Viewed -->
@if(isset($recentlyViewed) && $recentlyViewed->count() > 0)
<section class="section">
    <div class="section-header tg-reveal">
        <div>
            <h2>Recently Viewed</h2>
            <p>Pick up right where you left off</p>
        </div>
    </div>
    <div class="product-grid">
        @foreach($recentlyViewed as $product)
            @include('partials.product-card', ['product' => $product, 'staggerIndex' => $loop->index % 4])
        @endforeach
    </div>
</section>
@endif

<!-- Services -->
<section class="section">
    <div class="section-header tg-reveal">
        <div>
            <h2>Why Choose Taigon Investments</h2>
            <p>End-to-end IT infrastructure, supply, and maintenance across Tanzania</p>
        </div>
        <a href="{{ route('services.create') }}" class="btn-secondary">
            Book IT Service <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <div class="services-grid">
        <div class="service-card tg-reveal" style="--tg-stagger: 0;">
            <div class="service-icon"><i class="fas fa-laptop"></i></div>
            <h3>Genuine IT Hardware</h3>
            <p>Official Dell, HP, Lenovo, Apple, and Canon equipment with verified serial numbers and local warranty.</p>
        </div>
        <div class="service-card tg-reveal" style="--tg-stagger: 1;">
            <div class="service-icon"><i class="fas fa-video"></i></div>
            <h3>CCTV &amp; Security Systems</h3>
            <p>HD &amp; 4K Hikvision and Dahua surveillance installation for offices, warehouses, and homes.</p>
        </div>
        <div class="service-card tg-reveal" style="--tg-stagger: 2;">
            <div class="service-icon"><i class="fas fa-network-wired"></i></div>
            <h3>Enterprise Networking</h3>
            <p>Structured cabling, Ubiquiti UniFi Wi-Fi, switches, and secure office router deployments.</p>
        </div>
        <div class="service-card tg-reveal" style="--tg-stagger: 3;">
            <div class="service-icon"><i class="fas fa-tools"></i></div>
            <h3>Repairs &amp; Genuine Spares</h3>
            <p>Printer rollers, power supply boards, SSD/RAM upgrades, and fast turnaround diagnostics.</p>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('tgProductSlider');
    const track = document.getElementById('tgSliderTrack');
    if (!slider || !track) return;

    const slides = track.querySelectorAll('.tg-slide');
    const total = slides.length;
    if (total <= 1) return;

    const dots = slider.querySelectorAll('.tg-slider-dot');
    const prevBtn = document.getElementById('tgSliderPrev');
    const nextBtn = document.getElementById('tgSliderNext');
    let current = 0;
    let timer = null;
    const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function goTo(index) {
        current = (index + total) % total;
        track.style.transform = 'translateX(-' + (current * 100) + '%)';
        dots.forEach((dot, i) => dot.classList.toggle('active', i === current));
    }

    function startAuto() {
        if (reducedMotion || timer) return;
        timer = setInterval(() => goTo(current + 1), 5000);
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    prevBtn?.addEventListener('click', () => { stopAuto(); goTo(current - 1); startAuto(); });
    nextBtn?.addEventListener('click', () => { stopAuto(); goTo(current + 1); startAuto(); });
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            stopAuto();
            goTo(parseInt(dot.dataset.slideIndex || '0', 10));
            startAuto();
        });
    });

    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);

    let touchStartX = 0;
    slider.addEventListener('touchstart', e => { touchStartX = e.changedTouches[0].clientX; stopAuto(); }, { passive: true });
    slider.addEventListener('touchend', e => {
        const dx = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(dx) > 40) goTo(dx < 0 ? current + 1 : current - 1);
        startAuto();
    }, { passive: true });

    startAuto();
});
</script>
@endsection
