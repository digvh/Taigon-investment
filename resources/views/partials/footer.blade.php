<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Quick Links -->
            <div>
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('products.index') }}">Products</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </div>

            <!-- Top Categories -->
            <div>
                <h3>Top Categories</h3>
                <ul>
                    @php
                        try {
                            $categories = \Illuminate\Support\Facades\Cache::remember('footer_top_categories', 86400, function () {
                                return \App\Models\Category::where('status', 'active')->orderBy('display_order')->limit(5)->get();
                            });
                        } catch (\Exception $e) {
                            $categories = collect();
                        }
                    @endphp

                    @if($categories->count() > 0)
                        @foreach($categories as $cat)
                            <li>
                                <a href="{{ route('products.category', $cat->seo_slug) }}">
                                    {{ $cat->categories_name }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li style="color: #94a3b8;">Categories not available</li>
                    @endif
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> Arusha, Tanzania</p>
                <p><i class="fas fa-phone"></i> +255 740 610 143</p>
                <p><i class="fas fa-envelope"></i> info@taigoninvestment.co.tz</p>
                <div class="social-links">
                    <a href="https://wa.me/255740610143" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div style="margin-bottom: 0.9rem; display: flex; justify-content: center;">
                <a href="{{ route('home') }}" class="footer-logo-link" aria-label="Taigon Investments">
                    <img src="{{ asset('images/taigon-logo-dark.svg') }}" alt="Taigon Investments - Flexible Technology" style="height: 36px; width: auto; display: block;">
                </a>
            </div>
            &copy; {{ date('Y') }} Taigon Investments. All rights reserved. | IT Solutions & Hardware Store
        </div>
    </div>
</footer>
