<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="@yield('meta_robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1')">
    <meta name="description" content="@yield('meta_description', 'Taigon Investments - Flexible Technology, IT Hardware, Laptops, CCTV Cameras, Networking Equipment, Printers & IT Repair Services in Arusha, Tanzania')">
    <meta name="keywords" content="@yield('meta_keywords', 'Taigon Investments, IT hardware Tanzania, laptops Arusha, Dell HP Lenovo MacBook Tanzania, CCTV cameras Arusha, Ubiquiti MikroTik TP-Link routers, laser printers spares Tanzania')">
    <meta name="geo.region" content="TZ-01">
    <meta name="geo.placename" content="Arusha, Tanzania">
    <title>@yield('title', 'Taigon Investments - IT Hardware & Technology Solutions Tanzania')</title>
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">
    <meta property="og:site_name" content="Taigon Investments">
    <meta property="og:locale" content="en_TZ">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', trim(View::yieldContent('title', 'Taigon Investments')))">
    <meta property="og:description" content="@yield('meta_description', 'Taigon Investments - Flexible Technology, IT Solutions & Hardware Store Tanzania')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:image" content="@yield('og_image', asset('images/hero-glass.jpg'))">
    @stack('og_extra')
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', trim(View::yieldContent('title', 'Taigon Investments')))">
    <meta name="twitter:description" content="@yield('meta_description', 'Taigon Investments - Flexible Technology, IT Solutions & Hardware Store Tanzania')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/hero-glass.jpg'))">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/taigon-icon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/taigon-icon.svg') }}">
    <script>
        (function(){
            try {
                if (sessionStorage.getItem('taigon_logo_played') === '1') {
                    document.documentElement.classList.add('taigon-logo-played');
                }
                var rm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (!rm && 'IntersectionObserver' in window) {
                    document.documentElement.classList.add('tg-anim-ready');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Emerald Glassmorphism Design System -->
    <link rel="stylesheet" href="{{ asset('css/taigon-glass.css') }}">
    <script src="{{ asset('js/taigon-animations.js') }}" defer></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const lazyImages = document.querySelectorAll('.lazy');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            observer.unobserve(img);
                        }
                    });
                });
                lazyImages.forEach(img => observer.observe(img));
            } else {
                lazyImages.forEach(img => {
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                });
            }
        });
    </script>
    @stack('styles')
    @php
        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ComputerStore',
            'name' => 'Taigon Investments',
            'description' => 'IT Hardware, Laptops, Desktops, Printers, CCTV Surveillance, Networking Equipment, Spare Parts & IT Repair Services in Arusha, Tanzania.',
            'url' => route('home'),
            'logo' => asset('images/taigon-logo-light.svg'),
            'image' => asset('images/hero-glass.jpg'),
            'telephone' => '+255740610143',
            'email' => 'info@taigoninvestment.co.tz',
            'priceRange' => 'TZS',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Arusha',
                'addressRegion' => 'Arusha',
                'addressCountry' => 'TZ',
            ],
            'areaServed' => ['Arusha', 'Dar es Salaam', 'Mwanza', 'Dodoma', 'Kilimanjaro', 'Tanzania'],
            'sameAs' => ['https://wa.me/255740610143'],
        ];
        $siteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'Taigon Investments',
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => route('products.search') . '?query={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    <script type="application/ld+json">{!! json_encode($siteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @stack('structured_data')
</head>
<body>
    @include('partials.header')

    <main class="container" style="min-height: 65vh; padding-top: 2rem; padding-bottom: 2rem;">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if(session('info'))
            <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Floating Direct WhatsApp Contact Button -->
    <a href="https://wa.me/255740610143?text={{ rawurlencode('Hello Taigon Investments, I need assistance with your IT products and services.') }}"
       class="tg-whatsapp-fab"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat directly with Taigon Investments on WhatsApp"
       title="Chat with us on WhatsApp (+255 740 610 143)">
        <i class="fab fa-whatsapp"></i>
        <span>WhatsApp Us</span>
    </a>

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMessage">Success!</span>
    </div>

    @stack('scripts')

    <script>
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            const icon = toast.querySelector('i');

            if (type === 'success') {
                icon.className = 'fas fa-check-circle';
                toast.style.borderLeftColor = '#10b981';
            } else if (type === 'error') {
                icon.className = 'fas fa-exclamation-circle';
                toast.style.borderLeftColor = '#f87171';
            } else if (type === 'warning') {
                icon.className = 'fas fa-exclamation-triangle';
                toast.style.borderLeftColor = '#fbbf24';
            } else {
                icon.className = 'fas fa-info-circle';
                toast.style.borderLeftColor = '#38bdf8';
            }

            toastMessage.textContent = message;
            toast.classList.add('show');

            clearTimeout(window.toastTimeout);
            window.toastTimeout = setTimeout(() => {
                toast.classList.remove('show');
            }, 4000);
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.alert').forEach(el => {
                setTimeout(() => {
                    el.style.transition = 'opacity 0.5s';
                    el.style.opacity = '0';
                    setTimeout(() => { el.style.display = 'none'; }, 500);
                }, 5000);
            });

            document.querySelectorAll('.compare-add-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const btn = form.querySelector('button[type="submit"]');
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: new FormData(form)
                    })
                    .then(async res => {
                        const data = await res.json();
                        if (btn) btn.classList.remove('is-loading');
                        if (data.status === 'added' && btn) {
                            btn.classList.add('is-compared');
                        }
                        const badge = document.getElementById('headerCompareCount');
                        if (badge && typeof data.count === 'number') {
                            badge.textContent = data.count;
                            badge.style.display = data.count > 0 ? 'inline-flex' : 'none';
                        }
                        showToast(data.message || 'Updated comparison list.', res.ok ? 'success' : 'warning');
                    })
                    .catch(() => form.submit());
                });
            });

            document.querySelectorAll('.wishlist-add-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const btn = form.querySelector('button[type="submit"]');
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: new FormData(form)
                    })
                    .then(async res => {
                        const data = await res.json();
                        if (btn) {
                            btn.classList.remove('is-loading');
                            const icon = btn.querySelector('i');
                            if (icon) {
                                icon.classList.remove('far');
                                icon.classList.add('fas');
                            }
                            btn.style.color = '#f87171';
                            btn.style.borderColor = 'rgba(248, 113, 113, 0.55)';
                        }
                        const badge = document.getElementById('headerWishlistCount');
                        if (badge && typeof data.count === 'number') {
                            badge.textContent = data.count;
                            badge.style.display = data.count > 0 ? 'inline-flex' : 'none';
                        }
                        showToast(data.message || 'Saved to wishlist.', res.ok ? 'success' : 'info');
                    })
                    .catch(() => form.submit());
                });
            });
        });
    </script>
</body>
</html>
