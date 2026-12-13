@extends('layouts.home')

@section('title', 'Electro Store — Precision Electronics | Taha İLHAN (20222022391)')

@section('content')
    @if($heroProduct)
        <section class="hero-section">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-6">
                        <h1 class="hero-title">Workstation-grade hardware built for daily speed.</h1>
                        <p class="hero-lead">
                            Explore curated developer laptops, flagship 5G smartphones, studio noise-cancelling audio, and color-accurate 4K monitors — stocked and ready to ship.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('shop') }}" class="btn btn-brand px-4 py-2">
                                Browse Full Catalog <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <a href="{{ route('product.detail', $heroProduct->id) }}" class="btn btn-ink-outline px-4 py-2">
                                View {{ $heroProduct->title }}
                            </a>
                        </div>
                        <div class="hero-spec-list">
                            <span><i class="fas fa-shipping-fast me-2" style="color: var(--brand);"></i>24-Hour Dispatch</span>
                            <span><i class="fas fa-shield-alt me-2" style="color: var(--brand);"></i>2-Year Hardware Warranty</span>
                            <span><i class="fas fa-undo-alt me-2" style="color: var(--brand);"></i>30-Day Hassle-Free Returns</span>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <a href="{{ route('product.detail', $heroProduct->id) }}" class="hero-media-frame d-block text-decoration-none">
                            <img src="{{ $heroProduct->imageUrl() }}" alt="{{ $heroProduct->title }}">
                            <div class="hero-price-chip">
                                <div class="small" style="color: #cbd5e1;">{{ $heroProduct->title }}</div>
                                <div class="d-flex align-items-baseline gap-2 tabular-nums">
                                    <span class="fw-bold fs-5">${{ number_format($heroProduct->effectivePrice(), 2) }}</span>
                                    @if($heroProduct->hasDiscount())
                                        <span class="small text-decoration-line-through" style="color: #94a3b8;">${{ number_format($heroProduct->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="py-5" id="catalog">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <h2 class="h2 fw-bold mb-1">Featured Catalog</h2>
                    <p class="text-secondary mb-0">Live inventory synced from MySQL &mdash; filter by category or sort by price.</p>
                </div>

                <form action="{{ route('home') }}#catalog" method="GET" class="d-flex align-items-center gap-2">
                    @if($activeCategory)
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                    @if($searchQuery)
                        <input type="hidden" name="q" value="{{ $searchQuery }}">
                    @endif
                    <label for="homeSort" class="small text-secondary text-nowrap mb-0">Sort by</label>
                    <select id="homeSort" name="sort" class="form-select form-select-sm rounded-pill px-3" onchange="this.form.submit()">
                        <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Featured</option>
                        <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="discount" {{ $activeSort === 'discount' ? 'selected' : '' }}>Biggest Savings</option>
                    </select>
                </form>
            </div>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('home', array_filter(['sort' => $activeSort !== 'newest' ? $activeSort : null])) }}#catalog"
                   class="cat-chip {{ !$activeCategory ? 'active' : '' }}">
                    <span>All Products</span>
                    <span class="chip-count tabular-nums">{{ $categories->sum('products_count') }}</span>
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('home', array_filter(['category' => $category->id, 'sort' => $activeSort !== 'newest' ? $activeSort : null])) }}#catalog"
                       class="cat-chip {{ (string) $activeCategory === (string) $category->id ? 'active' : '' }}">
                        <span>{{ $category->title }}</span>
                        <span class="chip-count tabular-nums">{{ $category->products_count ?? 0 }}</span>
                    </a>
                @endforeach
            </div>

            @if($products->isEmpty())
                <div class="surface-panel p-5 text-center">
                    <h3 class="h5 fw-bold mb-2">No products match this filter</h3>
                    <p class="text-secondary mb-3">Try clearing your category filter or browsing the complete catalog.</p>
                    <a href="{{ route('home') }}#catalog" class="btn btn-brand">Show All Products</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($products as $product)
                        <div class="col-12 col-sm-6 col-lg-3">
                            @include('front.partials.product_card', ['product' => $product])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if($spotlightProducts->count() >= 2)
        <section class="py-4">
            <div class="container">
                <div class="row g-4">
                    @foreach($spotlightProducts->take(2) as $idx => $spot)
                        <div class="col-lg-6">
                            <div class="spotlight-card {{ $idx === 1 ? 'spotlight-card-dark' : '' }} p-4 h-100">
                                <div class="row align-items-center g-3 h-100">
                                    <div class="col-sm-7">
                                        <span class="badge rounded-pill mb-2 tabular-nums" style="background-color: var(--brand); color: #fff;">
                                            Save ${{ number_format($spot->discount, 0) }}
                                        </span>
                                        <h3 class="h4 fw-bold mb-2">{{ $spot->title }}</h3>
                                        <p class="small mb-3">{{ $spot->description }}</p>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="price-current tabular-nums">${{ number_format($spot->effectivePrice(), 2) }}</span>
                                            <a href="{{ route('product.detail', $spot->id) }}" class="btn btn-brand py-2 px-3 small">
                                                Inspect Deal
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <img src="{{ $spot->imageUrl() }}" alt="{{ $spot->title }}" class="img-fluid rounded-3 w-100" style="aspect-ratio: 4/3; object-fit: cover;">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="py-5" id="contact">
        <div class="container">
            <div class="surface-panel p-4 p-lg-5">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-5">
                        <h2 class="h3 fw-bold mb-2">Need help choosing hardware?</h2>
                        <p class="text-secondary mb-4">
                            Send a message about stock availability, bulk university orders, or workstation compatibility. Every inquiry is stored in MySQL and logged for observability.
                        </p>
                        <div class="d-flex flex-column gap-3 small text-secondary">
                            <div class="d-flex align-items-center gap-3">
                                <span class="brand-mark-icon flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.85rem;"><i class="fas fa-headset"></i></span>
                                <span>Average engineering support reply under 2 hours</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="brand-mark-icon flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.85rem; background-color: var(--surface-dark);"><i class="fas fa-lock"></i></span>
                                <span>Transactional checkout with live inventory checks</span>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        @if(session('contact_success'))
                            <div class="alert alert-success rounded-3 mb-3">
                                <i class="fas fa-check-circle me-2"></i>{{ session('contact_success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger rounded-3 mb-3">
                                <ul class="mb-0 ps-3 small">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST" class="row g-3">
                            @csrf
                            <div class="col-sm-6">
                                <label for="contactName" class="form-label small fw-semibold">Full Name</label>
                                <input id="contactName" type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name ?? '') }}" placeholder="Taha İLHAN" required>
                            </div>
                            <div class="col-sm-6">
                                <label for="contactEmail" class="form-label small fw-semibold">Email Address</label>
                                <input id="contactEmail" type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email ?? '') }}" placeholder="you@example.com" required>
                            </div>
                            <div class="col-12">
                                <label for="contactSubject" class="form-label small fw-semibold">Subject</label>
                                <input id="contactSubject" type="text" name="subject" class="form-control" value="{{ old('subject') }}" placeholder="Question about ProBook 14 stock" required>
                            </div>
                            <div class="col-12">
                                <label for="contactMessage" class="form-label small fw-semibold">Message</label>
                                <textarea id="contactMessage" name="message" rows="3" class="form-control" placeholder="Tell us what you are looking for..." required>{{ old('message') }}</textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-brand px-4">Send Inquiry</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
