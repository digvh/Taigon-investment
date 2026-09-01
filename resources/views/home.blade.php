@extends('layouts.app')

@section('title', 'Taigon Investments - IT Solutions & Hardware Tanzania')

@section('content')
<style>
    /* ============================================================
       HERO SECTION
    ============================================================ */
    .hero-section {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        padding: 4rem 1.5rem;
        text-align: center;
        border-radius: 24px;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 20% 50%, rgba(14,165,233,0.15) 0%, transparent 50%);
        pointer-events: none;
    }
    .hero-content {
        position: relative;
        z-index: 1;
        max-width: 700px;
        margin: 0 auto;
    }
    .hero-content h1 {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #fff, #0ea5e9, #f97316);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 1rem;
    }
    .hero-content p {
        font-size: 1.2rem;
        color: #94a3b8;
        margin-bottom: 2rem;
    }
    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* ============================================================
       STATS SECTION
    ============================================================ */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .stat-card {
        background: white;
        padding: 1.5rem;
        text-align: center;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
        transition: transform 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        border-bottom: 3px solid #0ea5e9;
    }
    .stat-card i {
        font-size: 2.5rem;
        color: #0ea5e9;
        margin-bottom: 0.75rem;
    }
    .stat-card .number {
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
    }
    .stat-card .label {
        color: #475569;
        font-size: 0.9rem;
    }

    /* ============================================================
       SERVICES SECTION
    ============================================================ */
    .section {
        margin: 3rem 0;
    }
    .section-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }
    .section-header h2 {
        font-size: 2rem;
        font-weight: 800;
        background: linear-gradient(135deg, #0ea5e9, #0369a1, #f97316);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .section-header p {
        color: #475569;
        max-width: 600px;
        margin: 0 auto;
    }
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }
    .service-card {
        background: white;
        padding: 2rem;
        text-align: center;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    .service-card::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #0ea5e9, #f97316);
        transform: scaleX(0);
        transition: transform 0.3s;
    }
    .service-card:hover::before {
        transform: scaleX(1);
    }
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        border-color: transparent;
    }
    .service-card i {
        font-size: 2.5rem;
        color: #0ea5e9;
        margin-bottom: 1rem;
    }
    .service-card h3 {
        font-size: 1.2rem;
        margin-bottom: 0.5rem;
    }
    .service-card p {
        color: #475569;
        font-size: 0.9rem;
    }

    /* ============================================================
       CATEGORIES SECTION
    ============================================================ */
    .categories-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1.5rem;
    }
    .category-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.3s;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        color: inherit;
        display: block;
    }
    .category-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
        border-color: #38bdf8;
    }
    .category-image {
        height: 160px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        position: relative;
    }
    .category-image i {
        font-size: 4rem;
        color: #0ea5e9;
        transition: all 0.3s;
    }
    .category-card:hover .category-image i {
        transform: scale(1.1) rotate(5deg);
    }
    .category-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(14,165,233,0.9), rgba(3,105,161,0.9));
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
    }
    .category-card:hover .category-overlay {
        opacity: 1;
    }
    .category-overlay span {
        color: white;
        font-weight: 600;
        font-size: 0.9rem;
    }
    .category-info {
        padding: 1rem;
        text-align: center;
    }
    .category-info h3 {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .category-info p {
        font-size: 0.75rem;
        color: #475569;
    }

    /* ============================================================
       PRODUCTS GRID
    ============================================================ */
    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 1.5rem;
    }

    /* ============================================================
       CTA BANNER
    ============================================================ */
    .cta-banner {
        background: linear-gradient(135deg, #0ea5e9, #0369a1, #f97316);
        border-radius: 24px;
        padding: 3rem 2rem;
        text-align: center;
        margin: 3rem 0;
        position: relative;
        overflow: hidden;
    }
    .cta-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: rotate 20s linear infinite;
    }
    @keyframes rotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    .cta-banner h2 {
        color: white;
        font-size: 1.8rem;
        position: relative;
        z-index: 1;
    }
    .cta-banner p {
        color: rgba(255,255,255,0.9);
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
    }
    .btn-light {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        color: #0369a1;
        padding: 0.8rem 2rem;
        border-radius: 2rem;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s;
        position: relative;
        z-index: 1;
    }
    .btn-light:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    /* ============================================================
       RESPONSIVE
    ============================================================ */
    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 2rem;
        }
        .hero-content p {
            font-size: 0.9rem;
        }
        .stats-grid {
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .categories-grid {
            grid-template-columns: 1fr 1fr;
        }
        .services-grid {
            grid-template-columns: 1fr;
        }
        .cta-banner h2 {
            font-size: 1.4rem;
        }
    }
    @media (max-width: 480px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .categories-grid {
            grid-template-columns: 1fr;
        }
        .hero-buttons {
            flex-direction: column;
            align-items: stretch;
        }
        .hero-buttons a {
            justify-content: center;
        }
        .cta-banner {
            padding: 2rem 1rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1>Premium IT Solutions & Hardware</h1>
        <p>Your trusted partner for quality computers, CCTV systems, networking equipment, and professional IT services in Tanzania</p>
        <div class="hero-buttons">
            <a href="{{ route('products.index') }}" class="btn-primary">
                <i class="fas fa-shopping-cart"></i> Shop Now
            </a>
            <a href="{{ route('about') }}" class="btn-secondary">
                <i class="fas fa-info-circle"></i> Learn More
            </a>
        </div>
    </div>
</section>

<!-- Stats Section -->
<div class="stats-grid">
    <div class="stat-card">
        <i class="fas fa-building"></i>
        <div class="number">4+</div>
        <div class="label">Branch Locations</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-users"></i>
        <div class="number">1000+</div>
        <div class="label">Happy Customers</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-box"></i>
        <div class="number">5000+</div>
        <div class="label">Products Sold</div>
    </div>
    <div class="stat-card">
        <i class="fas fa-headset"></i>
        <div class="number">24/7</div>
        <div class="label">Technical Support</div>
    </div>
</div>

<!-- Services Section -->
<section class="section">
    <div class="section-header">
        <h2>Our Services</h2>
        <p>Comprehensive IT solutions tailored to your needs</p>
    </div>
    <div class="services-grid">
        <div class="service-card">
            <i class="fas fa-network-wired"></i>
            <h3>Network Installation</h3>
            <p>Professional network setup, cabling, and configuration</p>
        </div>
        <div class="service-card">
            <i class="fas fa-video"></i>
            <h3>CCTV Systems</h3>
            <p>High-definition surveillance with remote access</p>
        </div>
        <div class="service-card">
            <i class="fas fa-laptop"></i>
            <h3>Computer Sales</h3>
            <p>New & refurbished computers from top brands</p>
        </div>
        <div class="service-card">
            <i class="fas fa-print"></i>
            <h3>Printer Services</h3>
            <p>Sales, consumables, repair & maintenance</p>
        </div>
        <div class="service-card">
            <i class="fas fa-microchip"></i>
            <h3>IT Spare Parts</h3>
            <p>Genuine computer components</p>
        </div>
        <div class="service-card">
            <i class="fas fa-tools"></i>
            <h3>Device Repair</h3>
            <p>Expert diagnosis and repair services</p>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section">
    <div class="section-header">
        <h2>Shop by Category</h2>
        <p>Browse our extensive range of IT products</p>
    </div>
    <div class="categories-grid">
        @if(isset($categories) && $categories->count() > 0)
            @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->categories_name]) }}" class="category-card">
                    <div class="category-image">
                        <i class="fas fa-folder"></i>
                        <div class="category-overlay">
                            <span><i class="fas fa-arrow-right"></i> Shop Now</span>
                        </div>
                    </div>
                    <div class="category-info">
                        <h3>{{ $category->categories_name }}</h3>
                        <p>{{ $category->products()->where('status', 'active')->count() }} products</p>
                    </div>
                </a>
            @endforeach
        @else
            <p style="text-align:center; color: #475569; grid-column: 1 / -1;">Categories loading...</p>
        @endif
    </div>
</section>

<!-- Featured Products -->
<section class="section">
    <div class="section-header">
        <h2>Featured Products</h2>
        <p>Shop our most popular IT equipment</p>
    </div>
    <div class="products-grid">
        @if(isset($featuredProducts) && $featuredProducts->count() > 0)
            @foreach($featuredProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        @else
            <p style="text-align:center; color: #475569; grid-column: 1 / -1;">No featured products available.</p>
        @endif
    </div>
</section>

<!-- CTA Banner -->
<div class="cta-banner">
    <h2>Need Technical Support or Installation?</h2>
    <p>Our certified technicians are ready to help with all your IT needs</p>
    <a href="{{ route('contact') }}" class="btn-light">
        <i class="fas fa-phone-alt"></i> Contact Us Today
    </a>
</div>
@endsection
