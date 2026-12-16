@extends('layouts.app')

@section('title', 'Contact Us - Taigon Investments')
@section('meta_description', 'Contact Taigon Investments in Arusha - Get in touch with our team for IT solutions, support, and inquiries')

@section('content')
<div class="contact-page">
    <!-- Hero -->
    <div class="contact-hero">
        <h1>Get In Touch</h1>
        <p>Have questions? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
    </div>

    <div class="contact-grid">
        <!-- Contact Info -->
        <div class="contact-info">
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="info-content">
                    <h3>Visit Our Headquarters</h3>
                    <p>Arusha, Tanzania<br>Located in the city center</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                <div class="info-content">
                    <h3>Call Us</h3>
                    <p>+255 740 610 143<br>+255 667 350 570</p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class="fas fa-envelope"></i></div>
                <div class="info-content">
                    <h3>Email Us</h3>
                    <p><a href="mailto:info@taigoninvestment.co.tz">info@taigoninvestment.co.tz</a></p>
                </div>
            </div>
            <div class="info-card">
                <div class="info-icon"><i class="fab fa-whatsapp"></i></div>
                <div class="info-content">
                    <h3>WhatsApp</h3>
                    <p><a href="https://wa.me/255740610143">+255 740 610 143</a></p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-form-card">
            <h2>Send a Message</h2>
            <p class="form-subtitle">Fill out the form below and we'll get back to you within 24 hours</p>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <form action="{{ route('contact') }}" method="POST">
                @csrf
                <div style="position:absolute; left:-9999px; opacity:0; height:0; overflow:hidden;" aria-hidden="true">
                    <label for="contact_website">Website</label>
                    <input type="text" id="contact_website" name="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Amina Hassan" autocomplete="name" required>
                        @error('name') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="e.g. amina@example.com" autocomplete="email" required>
                        @error('email') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="e.g. +255 740 610 143" autocomplete="tel">
                        @error('phone') <span class="error">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <select name="subject">
                            <option value="General Inquiry" {{ old('subject') === 'General Inquiry' ? 'selected' : '' }}>General Inquiry</option>
                            <option value="Product Support" {{ old('subject') === 'Product Support' ? 'selected' : '' }}>Product Support</option>
                            <option value="Sales" {{ old('subject') === 'Sales' ? 'selected' : '' }}>Sales</option>
                            <option value="Technical Support" {{ old('subject') === 'Technical Support' ? 'selected' : '' }}>Technical Support</option>
                            <option value="Installation Service" {{ old('subject') === 'Installation Service' ? 'selected' : '' }}>Installation Service</option>
                            <option value="Partnership" {{ old('subject') === 'Partnership' ? 'selected' : '' }}>Partnership</option>
                        </select>
                        @error('subject') <span class="error">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="form-group">
                    <label>Message *</label>
                    <textarea name="message" rows="5" placeholder="Write your inquiry here (e.g. product model, quantity, CCTV setup, or repair issue)..." required>{{ old('message') }}</textarea>
                    @error('message') <span class="error">{{ $message }}</span> @enderror
                </div>
                <button type="submit" class="btn-primary btn-submit">
                    <i class="fas fa-paper-plane"></i> Send Message
                </button>
            </form>
        </div>
    </div>

    <!-- Branch Details -->
    <div class="branch-section">
        <div class="branch-header">
            <i class="fas fa-building"></i>
            <h2>Our Main Branch - Arusha</h2>
        </div>
        <div class="branch-details">
            <div class="branch-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h4>Address</h4>
                    <p>Arusha City Center, Arusha, Tanzania</p>
                </div>
            </div>
            <div class="branch-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <h4>Phone</h4>
                    <p>+255 740 610 143 | +255 667 350 570</p>
                </div>
            </div>
            <div class="branch-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email</h4>
                    <p>info@taigoninvestment.co.tz</p>
                </div>
            </div>
            <div class="branch-item">
                <i class="fas fa-clock"></i>
                <div>
                    <h4>Business Hours</h4>
                    <p>Mon-Fri: 8AM - 6PM | Sat: 9AM - 4PM</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="map-section">
        <div class="map-container">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1019523.437572913!2d35.5!3d-3.5!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x18364b2c7f8b5b3d%3A0x8b9e5e8c8b5b3d!2sArusha%2C%20Tanzania!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" allowfullscreen loading="lazy"></iframe>
        </div>
    </div>
</div>

<style>
    .contact-page { padding: 1rem 0; }
    .contact-hero {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: var(--radius-xl);
        padding: 3rem;
        margin-bottom: 3rem;
        text-align: center;
        color: white;
    }
    .contact-hero h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; }
    .contact-hero p { font-size: 1.1rem; opacity: 0.95; max-width: 600px; margin: 0 auto; }
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }
    .contact-info { display: flex; flex-direction: column; gap: 1.5rem; }
    .info-card {
        background: var(--glass-bg);
        backdrop-filter: blur(16px);
        border-radius: var(--radius-lg);
        padding: 1.5rem;
        display: flex; align-items: flex-start; gap: 1rem;
        border: 1px solid var(--glass-border);
        transition: all 0.3s;
    }
    .info-card:hover { transform: translateX(5px); box-shadow: var(--shadow-glow); border-color: var(--emerald-bright); }
    .info-icon {
        width: 50px; height: 50px;
        background: rgba(16, 185, 129, 0.16);
        border: 1px solid rgba(16, 185, 129, 0.35);
        border-radius: var(--radius-md);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .info-icon i { font-size: 1.5rem; color: var(--emerald-bright); }
    .info-content h3 { font-size: 1.1rem; margin-bottom: 0.25rem; color: #f8fafc; }
    .info-content p, .info-content a {
        color: var(--text-mid); text-decoration: none; font-size: 0.9rem; line-height: 1.6;
    }
    .info-content a:hover { color: var(--emerald-bright); }
    .contact-form-card {
        background: var(--glass-bg);
        backdrop-filter: blur(18px);
        border-radius: var(--radius-xl);
        padding: 2rem;
        box-shadow: var(--shadow-glass);
        border: 1px solid var(--glass-border);
    }
    .contact-form-card h2 {
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #ffffff, #34d399);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    .form-subtitle { color: var(--text-mid); margin-bottom: 1.5rem; font-size: 0.9rem; }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .form-group { display: flex; flex-direction: column; gap: 0.25rem; margin-bottom: 0.75rem; }
    .form-group label { font-weight: 600; font-size: 0.85rem; color: #f8fafc; }
    .form-group input, .form-group select, .form-group textarea {
        padding: 0.75rem 1rem;
        background: rgba(15, 23, 42, 0.78);
        color: #f8fafc;
        border: 1.5px solid rgba(148, 163, 184, 0.28);
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        font-family: inherit;
        transition: all 0.2s;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
        outline: none; border-color: var(--emerald-bright);
        box-shadow: 0 0 0 3px var(--primary-glow);
    }
    .form-group .error {
        font-size: 0.75rem; color: var(--danger);
        margin-top: 0.25rem;
    }
    .btn-submit {
        width: 100%; justify-content: center; padding: 0.9rem;
        font-size: 1rem;
    }
    .branch-section {
        background: var(--glass-bg);
        backdrop-filter: blur(18px);
        border-radius: var(--radius-xl);
        padding: 2rem;
        margin-bottom: 3rem;
        border: 1px solid var(--glass-border);
        box-shadow: var(--shadow-glass);
    }
    .branch-header {
        display: flex; align-items: center; gap: 1rem;
        margin-bottom: 1.5rem;
        border-bottom: 2px solid var(--emerald);
        padding-bottom: 0.75rem;
        display: inline-flex;
    }
    .branch-header i { font-size: 2rem; color: var(--emerald-bright); }
    .branch-header h2 { font-size: 1.5rem; color: #f8fafc; }
    .branch-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-top: 1rem;
    }
    .branch-item {
        display: flex; align-items: center; gap: 1rem;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.04);
        border-radius: var(--radius-lg);
        border: 1px solid rgba(148, 163, 184, 0.2);
        transition: all 0.3s;
    }
    .branch-item:hover { transform: translateY(-3px); box-shadow: var(--shadow-glow); border-color: var(--emerald-bright); }
    .branch-item i { font-size: 1.5rem; color: var(--emerald-bright); width: 40px; text-align: center; }
    .branch-item h4 { font-size: 0.85rem; color: var(--text-light); margin-bottom: 0.25rem; }
    .branch-item p { font-size: 1rem; font-weight: 500; color: #f8fafc; }
    .map-section { margin-bottom: 3rem; }
    .map-container {
        background: var(--glass-bg);
        border-radius: var(--radius-xl);
        overflow: hidden;
        box-shadow: var(--shadow-glass);
        border: 1px solid var(--glass-border);
    }
    .map-container iframe { width: 100%; height: 400px; border: none; display: block; }

    @media (max-width: 900px) {
        .contact-grid { grid-template-columns: 1fr; }
        .contact-hero { padding: 2rem; }
        .contact-hero h1 { font-size: 1.8rem; }
        .form-row { grid-template-columns: 1fr; }
        .branch-details { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .info-card { flex-direction: column; align-items: center; text-align: center; }
        .branch-item { flex-direction: column; text-align: center; }
        .contact-form-card { padding: 1.5rem; }
        .map-container iframe { height: 250px; }
    }
</style>
@endsection
