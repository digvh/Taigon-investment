@extends('layouts.app')

@section('title', 'About Us - Taigon Investments')
@section('meta_description', 'Learn about Taigon Investments - Your trusted IT solutions partner in Tanzania since 2015')

@section('content')
<div class="about-page">
    <!-- Hero -->
    <div class="about-hero">
        <h1>About Taigon Investments</h1>
        <p>Your trusted partner for IT solutions, computer hardware, CCTV installation, and network services in Tanzania since 2015</p>
    </div>

    <!-- Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <i class="fas fa-calendar-alt"></i>
            <div class="number">10+</div>
            <div class="label">Years of Experience</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-users"></i>
            <div class="number">5,000+</div>
            <div class="label">Happy Customers</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-box"></i>
            <div class="number">10,000+</div>
            <div class="label">Products Sold</div>
        </div>
        <div class="stat-card">
            <i class="fas fa-headset"></i>
            <div class="number">24/7</div>
            <div class="label">Support Available</div>
        </div>
    </div>

    <!-- About Content -->
    <div class="about-content">
        <div class="about-text">
            <h2>Who We Are</h2>
            <p>Taigon Investments is a premier IT solutions provider headquartered in Arusha, Tanzania. Founded in 2015, we have grown to become one of the most trusted names in the Tanzanian IT industry, serving thousands of satisfied customers across the country.</p>
            <p>Our team of certified technicians and IT professionals is dedicated to delivering cutting-edge technology solutions that meet the unique needs of businesses and individuals alike.</p>
            <p>We pride ourselves on offering high-quality products at competitive prices, backed by exceptional customer service and technical support.</p>
        </div>
        <div class="about-image">
            <img src="{{ asset('images/about-office.jpg') }}" alt="Taigon Investments Office" onerror="this.src='{{ asset('images/hero-glass.jpg') }}'">
        </div>
    </div>

    <!-- Mission & Vision -->
    <div class="mission-vision">
        <div class="mv-card">
            <i class="fas fa-bullseye"></i>
            <h3>Our Mission</h3>
            <p>To bridge the technology gap in Tanzania by providing high-quality IT products and services that empower businesses and individuals to achieve their full potential in the digital age.</p>
        </div>
        <div class="mv-card">
            <i class="fas fa-eye"></i>
            <h3>Our Vision</h3>
            <p>To become Tanzania's most trusted and innovative IT solutions provider, recognized for excellence in service, quality, and customer satisfaction.</p>
        </div>
    </div>

    <!-- Services -->
    <div class="services-section">
        <h2 class="section-title">What We Offer</h2>
        <div class="services-grid">
            <div class="service-card">
                <i class="fas fa-network-wired"></i>
                <h3>Network Installation</h3>
                <p>Professional network setup, structured cabling, router configuration, and network security solutions</p>
            </div>
            <div class="service-card">
                <i class="fas fa-video"></i>
                <h3>CCTV Systems</h3>
                <p>High-definition surveillance cameras with remote access and 24/7 recording capabilities</p>
            </div>
            <div class="service-card">
                <i class="fas fa-laptop"></i>
                <h3>Computer Sales</h3>
                <p>New and refurbished computers from top brands including Dell, HP, Lenovo, and Apple</p>
            </div>
            <div class="service-card">
                <i class="fas fa-print"></i>
                <h3>Printer Services</h3>
                <p>Printer sales, consumables, repair, and maintenance for all major brands</p>
            </div>
            <div class="service-card">
                <i class="fas fa-microchip"></i>
                <h3>IT Spare Parts</h3>
                <p>Genuine computer components including processors, RAM, hard drives, and motherboards</p>
            </div>
            <div class="service-card">
                <i class="fas fa-tools"></i>
                <h3>Device Repair</h3>
                <p>Expert diagnosis and repair for computers, printers, and other electronic devices</p>
            </div>
        </div>
    </div>

    <!-- Contact CTA -->
    <div class="cta-section">
        <h2>Ready to work with us?</h2>
        <p>Get in touch with our team for all your IT needs</p>
        <a href="{{ route('contact') }}" class="btn-light">
            <i class="fas fa-envelope"></i> Contact Us Today
        </a>
    </div>
</div>

<style>
    .about-page { padding: 1rem 0; }
    .about-hero {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: var(--radius-xl);
        padding: 3rem;
        margin-bottom: 3rem;
        text-align: center;
        color: white;
    }
    .about-hero h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; }
    .about-hero p { font-size: 1.1rem; opacity: 0.95; max-width: 700px; margin: 0 auto; }
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .stat-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        text-align: center;
        box-shadow: var(--shadow-glass);
        border: 1px solid var(--glass-border);
        transition: transform 0.3s, border-color 0.3s;
    }
    .stat-card:hover { transform: translateY(-5px); border-color: var(--emerald-bright); box-shadow: var(--shadow-glow); }
    .stat-card i { font-size: 2.5rem; color: var(--emerald-bright); margin-bottom: 0.75rem; }
    .stat-card .number { font-size: 2rem; font-weight: 800; color: #f8fafc; }
    .stat-card .label { color: var(--text-mid); font-size: 0.9rem; }
    .about-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 3rem;
        margin-bottom: 3rem;
    }
    .about-text h2 {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #ffffff, #34d399);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .about-text p { color: var(--text-mid); margin-bottom: 1rem; line-height: 1.7; }
    .about-image {
        background: rgba(13, 28, 22, 0.72);
        border: 1px solid var(--glass-border);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-glass);
        min-height: 300px;
        display: flex; align-items: center; justify-content: center;
    }
    .about-image img { width: 100%; height: 100%; object-fit: cover; }
    .mission-vision {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .mv-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 2rem;
        text-align: center;
        border: 1px solid var(--glass-border);
        transition: all 0.3s;
    }
    .mv-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-glow); border-color: var(--emerald-bright); }
    .mv-card i { font-size: 2rem; color: var(--emerald-bright); margin-bottom: 1rem; }
    .mv-card h3 { font-size: 1.3rem; margin-bottom: 0.75rem; color: #f8fafc; }
    .mv-card p { color: var(--text-mid); }
    .services-section { margin-bottom: 3rem; }
    .section-title {
        text-align: center;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 2rem;
        background: linear-gradient(135deg, #ffffff, #34d399);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .services-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
    }
    .service-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        text-align: center;
        transition: all 0.3s;
        border: 1px solid var(--glass-border);
    }
    .service-card:hover { transform: translateY(-5px); box-shadow: var(--shadow-glow); border-color: var(--emerald-bright); }
    .service-card i { font-size: 2rem; color: var(--emerald-bright); margin-bottom: 1rem; }
    .service-card h3 { font-size: 1.1rem; margin-bottom: 0.5rem; color: #f8fafc; }
    .service-card p { color: var(--text-mid); font-size: 0.85rem; }
    .cta-section {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: var(--radius-xl);
        padding: 3rem;
        text-align: center;
        color: white;
    }
    .cta-section h2 { font-size: 1.8rem; margin-bottom: 0.5rem; }
    .cta-section p { margin-bottom: 1.5rem; opacity: 0.9; }
    .btn-light {
        display: inline-flex; align-items: center; gap: 0.5rem;
        background: white; color: var(--primary-dark);
        padding: 0.8rem 2rem; border-radius: 2rem;
        text-decoration: none; font-weight: 600;
        transition: all 0.3s;
    }
    .btn-light:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

    @media (max-width: 900px) {
        .about-content { grid-template-columns: 1fr; }
        .mission-vision { grid-template-columns: 1fr; }
        .about-hero { padding: 2rem; }
        .about-hero h1 { font-size: 1.8rem; }
    }
    @media (max-width: 600px) {
        .stats-grid { grid-template-columns: 1fr 1fr; }
        .services-grid { grid-template-columns: 1fr; }
        .stat-card .number { font-size: 1.5rem; }
        .cta-section { padding: 2rem; }
    }
    @media (max-width: 480px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
@endsection
