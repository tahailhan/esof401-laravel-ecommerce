<div class="utility-bar py-2">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <span>Free express shipping on orders over $250</span>
            <span class="d-none d-md-inline text-secondary">|</span>
            <a href="{{ url('/#contact') }}" class="d-none d-md-inline">Support</a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="fw-semibold text-white">Taha İLHAN (20222022391)</span>
            <a href="{{ route('health') }}" class="status-pill" title="Live application health check">
                <span class="status-dot"></span> System Healthy
            </a>
        </div>
    </div>
</div>

<header class="site-header">
    <div class="container py-3">
        <div class="row align-items-center g-3">
            <div class="col-6 col-lg-3">
                <a href="{{ route('home') }}" class="brand-mark text-decoration-none">
                    <span class="brand-mark-icon"><i class="fas fa-bolt"></i></span>
                    <span>Electro</span>
                </a>
            </div>

            <div class="col-12 col-lg-6 order-3 order-lg-2">
                <form action="{{ route('shop') }}" method="GET" class="header-search" role="search">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search laptops, smartphones, headphones, 4K monitors..." aria-label="Search products">
                    <select name="category" aria-label="Filter by category" class="d-none d-sm-block">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->title }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" aria-label="Submit search">
                        <i class="fas fa-search me-1"></i> <span class="d-none d-sm-inline">Search</span>
                    </button>
                </form>
            </div>

            <div class="col-6 col-lg-3 order-2 order-lg-3 d-flex justify-content-end align-items-center gap-2">
                <a href="{{ route('cart.index') }}" class="btn btn-ink-outline py-2 px-3 d-inline-flex align-items-center gap-2 position-relative">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="d-none d-sm-inline">Cart</span>
                    @if(($cartCount ?? 0) > 0)
                        <span class="badge rounded-pill tabular-nums" style="background-color: var(--brand); color: #fff;">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    <div class="dropdown">
                        <button class="btn btn-brand py-2 px-3 dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i>
                            <span class="d-none d-md-inline">{{ Str::limit(Auth::user()->name, 14) }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2">
                            @if(Auth::user()->hasRole('admin'))
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-sliders-h me-2 text-muted"></i>Admin Panel</a></li>
                                <li><hr class="dropdown-divider"></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('cart.index') }}"><i class="fas fa-shopping-bag me-2 text-muted"></i>My Cart</a></li>
                            <li><a class="dropdown-item" href="{{ route('checkout') }}"><i class="fas fa-credit-card me-2 text-muted"></i>Checkout</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Sign Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-brand py-2 px-3">
                        <i class="fas fa-sign-in-alt me-1"></i> Sign In
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <nav class="sub-nav" aria-label="Main navigation">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between py-1 overflow-auto gap-1">
                <div class="d-flex align-items-center gap-1 flex-nowrap">
                    <a href="{{ route('home') }}" class="nav-link text-nowrap {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('shop') }}" class="nav-link text-nowrap {{ request()->routeIs('shop') && !request('category') ? 'active' : '' }}">All Products</a>
                    @foreach($categories as $cat)
                        <a href="{{ route('shop', ['category' => $cat->id]) }}"
                           class="nav-link text-nowrap {{ (string) request('category') === (string) $cat->id ? 'active' : '' }}">
                            {{ $cat->title }}
                        </a>
                    @endforeach
                </div>
                <div class="d-none d-lg-flex align-items-center gap-2">
                    <a href="{{ url('/#contact') }}" class="nav-link">Contact</a>
                    <a href="{{ route('api.products') }}" class="nav-link">Catalog API</a>
                </div>
            </div>
        </div>
    </nav>
</header>
