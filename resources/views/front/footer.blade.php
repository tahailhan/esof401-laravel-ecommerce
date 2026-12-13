<footer class="site-footer pt-5 pb-4">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4">
                <a href="{{ route('home') }}" class="brand-mark text-white text-decoration-none mb-3">
                    <span class="brand-mark-icon"><i class="fas fa-bolt"></i></span>
                    <span>Electro</span>
                </a>
                <p class="mt-2 mb-3" style="max-width: 36ch; color: #94a3b8; font-size: 0.92rem;">
                    Curated developer laptops, flagship smartphones, active noise-cancelling audio, and calibrated 4K workstation gear.
                </p>
                <div class="d-flex gap-3 small">
                    <a href="{{ route('health') }}"><i class="fas fa-heartbeat me-1 text-success"></i> /health</a>
                    <a href="{{ route('metrics') }}"><i class="fas fa-chart-line me-1 text-warning"></i> /metrics</a>
                    <a href="{{ route('api.products') }}"><i class="fas fa-code me-1 text-info"></i> /api/products</a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h5>Shop</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('shop') }}">All Products</a></li>
                    @foreach($categories as $cat)
                        <li><a href="{{ route('shop', ['category' => $cat->id]) }}">{{ $cat->title }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="col-6 col-lg-3">
                <h5>Account &amp; Orders</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('cart.index') }}">Shopping Cart</a></li>
                    <li><a href="{{ route('checkout') }}">Checkout</a></li>
                    <li><a href="{{ route('login') }}">Customer / Admin Sign In</a></li>
                    <li><a href="{{ url('/#contact') }}">Customer Support</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h5>Contact &amp; Location</h5>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small" style="color: #94a3b8;">
                    <li><i class="fas fa-map-marker-alt me-2 text-warning"></i>Istanbul Nisantasi University, Maslak</li>
                    <li><i class="fas fa-envelope me-2 text-warning"></i>support@electro-store.local</li>
                    <li><i class="fas fa-clock me-2 text-warning"></i>Mon–Sat: 09:00 – 19:00 TRT</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} Electro E-Commerce &middot; Taha İLHAN (20222022391)</span>
            <span>Software Deployment &amp; Maintenance &mdash; Software Engineering</span>
        </div>
    </div>
</footer>
