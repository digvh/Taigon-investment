<header class="modern-header">
    <div class="container header-container">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="logo-area" aria-label="Taigon Investments Home">
            <span class="logo-desktop-mark">
                @include('partials.logo', ['variant' => 'dark', 'animate' => true, 'uid' => 'header'])
            </span>
            <img src="{{ asset('images/taigon-icon-dark.svg') }}"
                 alt="Taigon Investments"
                 class="logo-mobile-icon"
                 width="36"
                 height="36">
        </a>

        <!-- Search -->
        <form action="{{ route('products.search') }}" method="GET" class="search-wrapper">
            <input type="text" name="query" id="search-input" placeholder="Search products..." autocomplete="off">
            <button type="submit"><i class="fas fa-search"></i></button>
            <div id="suggestions" class="suggestions"></div>
        </form>

        <!-- Auth & Actions -->
        <div class="auth-area">

            @auth
                <span class="welcome-text">Hi, {{ Auth::user()->username }}</span>
                <a href="{{ route('logout') }}" class="btn-auth btn-logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i><span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
            @else
                <a href="{{ route('login') }}" class="btn-auth btn-login">
                    <i class="fas fa-sign-in-alt"></i><span>Login</span>
                </a>
            @endauth
            <a href="{{ route('orders.track') }}" class="btn-auth btn-track">
                <i class="fas fa-truck"></i><span>Track</span>
            </a>
            <a href="{{ route('cart.index') }}" class="btn-auth btn-cart" style="position: relative;">
                <i class="fas fa-shopping-cart"></i>
                <span>Cart</span>
                @if(session('cart_count', 0) > 0)
                    <span class="cart-badge">{{ session('cart_count') }}</span>
                @endif
            </a>
            <button type="button"
                    id="mobileMenuToggle"
                    class="mobile-nav-toggle"
                    aria-label="Toggle navigation menu"
                    aria-expanded="false"
                    aria-controls="mainNavigation">
                <i class="fas fa-bars"></i>
                <span>Menu</span>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="main-nav" id="mainNavigation">
            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <i class="fas fa-home"></i><span>Home</span>
            </a>
            <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                <i class="fas fa-laptop"></i><span>Products</span>
            </a>
            <a href="{{ route('compare.index') }}" class="nav-link {{ request()->routeIs('compare.*') ? 'active' : '' }}">
                <i class="fas fa-balance-scale"></i><span>Compare</span>
                <span id="headerCompareCount" class="nav-pill-count" style="{{ count(session('compare_products', [])) > 0 ? '' : 'display:none;' }}">
                    {{ count(session('compare_products', [])) }}
                </span>
            </a>
            @php $wishlistCount = app(\App\Services\WishlistService::class)->getCount(); @endphp
            <a href="{{ route('wishlist.index') }}" class="nav-link {{ request()->routeIs('wishlist.*') ? 'active' : '' }}">
                <i class="fas fa-heart"></i><span>Wishlist</span>
                <span id="headerWishlistCount" class="nav-pill-count" style="{{ $wishlistCount > 0 ? '' : 'display:none;' }}">
                    {{ $wishlistCount }}
                </span>
            </a>
            <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                <i class="fas fa-info-circle"></i><span>About</span>
            </a>
            <a href="{{ route('quotations.create') }}" class="nav-link {{ request()->routeIs('quotations.*', 'bulk-orders.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i><span>Request Quote</span>
            </a>
            <a href="{{ route('services.create') }}" class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">
                <i class="fas fa-tools"></i><span>IT Services</span>
            </a>
            <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                <i class="fas fa-envelope"></i><span>Contact</span>
            </a>
            @auth
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">
                        <i class="fas fa-user-shield"></i><span>Admin</span>
                    </a>
                @endif
                @if(Auth::user()->isCourier())
                    <a href="{{ route('courier.dashboard') }}" class="nav-link">
                        <i class="fas fa-truck"></i><span>Courier</span>
                    </a>
                @endif
                @if(Auth::user()->isCustomer())
                    <a href="{{ route('customer.dashboard') }}" class="nav-link">
                        <i class="fas fa-user"></i><span>My Account</span>
                    </a>
                @endif
            @endauth
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('search-input');
        const suggestions = document.getElementById('suggestions');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                if (query.length < 2) {
                    suggestions.style.display = 'none';
                    return;
                }
                fetch(`{{ route('products.search') }}?query=${encodeURIComponent(query)}&suggest=1`)
                    .then(res => res.json())
                    .then(data => {
                        suggestions.innerHTML = '';
                        if (data.length > 0) {
                            suggestions.style.display = 'block';
                            data.forEach(item => {
                                const div = document.createElement('div');
                                div.className = 'suggestion-item';
                                const link = document.createElement('a');
                                link.href = `/products/${encodeURIComponent(item.id)}`;
                                link.textContent = item.name;
                                div.appendChild(link);
                                suggestions.appendChild(div);
                            });
                        } else {
                            suggestions.style.display = 'none';
                        }
                    })
                    .catch(() => { suggestions.style.display = 'none'; });
            });

            document.addEventListener('click', function(e) {
                if (!e.target.closest('.search-wrapper')) {
                    suggestions.style.display = 'none';
                }
            });
        }

        const mobileToggle = document.getElementById('mobileMenuToggle');
        const mainNav = document.getElementById('mainNavigation');
        if (mobileToggle && mainNav) {
            mobileToggle.addEventListener('click', function() {
                const open = mainNav.classList.toggle('is-open');
                mobileToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                const icon = mobileToggle.querySelector('i');
                if (icon) {
                    icon.className = open ? 'fas fa-times' : 'fas fa-bars';
                }
            });
        }
    });
</script>
