@extends('layouts.home')

@section('title', $product->title . ' — Electro Store')

@section('content')
    <section class="bg-white border-bottom py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('shop') }}">Shop</a></li>
                    @if($product->category)
                        <li class="breadcrumb-item">
                            <a href="{{ route('shop', ['category' => $product->category->id]) }}">{{ $product->category->title }}</a>
                        </li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->title }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="surface-panel p-4 p-lg-5 mb-5">
                <div class="row g-4 g-lg-5 align-items-start">
                    <div class="col-lg-6">
                        <div class="rounded-4 overflow-hidden border" style="background-color: var(--surface-subtle);">
                            <img src="{{ $product->imageUrl() }}" class="img-fluid w-100" style="aspect-ratio: 4/3; object-fit: cover;" alt="{{ $product->title }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if($product->category)
                                <a href="{{ route('shop', ['category' => $product->category->id]) }}" class="badge rounded-pill text-decoration-none" style="background-color: var(--surface-subtle); color: var(--ink-secondary);">
                                    {{ $product->category->title }}
                                </a>
                            @endif
                            @if($product->stock > 5)
                                <span class="badge rounded-pill tabular-nums" style="background-color: var(--success-soft); color: var(--success);">
                                    In Stock ({{ $product->stock }} units)
                                </span>
                            @elseif($product->stock > 0)
                                <span class="badge rounded-pill tabular-nums" style="background-color: #fef2f2; color: var(--danger);">
                                    Low Stock &mdash; Only {{ $product->stock }} left
                                </span>
                            @else
                                <span class="badge rounded-pill" style="background-color: #fef2f2; color: var(--danger);">Out of Stock</span>
                            @endif
                        </div>

                        <h1 class="h2 fw-bold mb-3">{{ $product->title }}</h1>

                        <div class="d-flex align-items-baseline gap-3 mb-4 tabular-nums">
                            <span class="fs-2 fw-bold" style="font-family: 'Plus Jakarta Sans', sans-serif; color: var(--ink-primary);">
                                ${{ number_format($product->effectivePrice(), 2) }}
                            </span>
                            @if($product->hasDiscount())
                                <span class="fs-5 text-decoration-line-through text-muted">${{ number_format($product->price, 2) }}</span>
                                <span class="badge rounded-pill" style="background-color: var(--brand-soft); color: var(--brand); border: 1px solid var(--brand-border);">
                                    Save ${{ number_format($product->discount, 2) }}
                                </span>
                            @endif
                        </div>

                        <p class="text-secondary mb-3">{{ $product->description }}</p>

                        @if($product->detail)
                            <div class="p-3 rounded-3 mb-4" style="background-color: var(--surface-subtle); font-size: 0.92rem; color: var(--ink-secondary);">
                                <div class="fw-semibold text-dark mb-1">Technical Highlights</div>
                                <div>{!! strip_tags($product->detail, '<p><br><ul><li><strong><em>') !!}</div>
                            </div>
                        @endif

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex flex-wrap align-items-center gap-3 mb-4">
                            @csrf
                            <div class="d-flex align-items-center gap-2">
                                <label for="qtyInput" class="small fw-semibold text-secondary mb-0">Quantity</label>
                                <input id="qtyInput" class="form-control text-center tabular-nums" type="number" name="quantity" value="1" min="1" max="{{ max(1, $product->stock) }}" style="width: 82px;">
                            </div>
                            <button type="submit" class="btn btn-brand px-4 py-2 flex-grow-1 flex-sm-grow-0" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                <i class="fas fa-shopping-bag me-2"></i> Add to Cart
                            </button>
                            <a href="{{ route('shop') }}" class="btn btn-ink-outline py-2 px-3">Continue Shopping</a>
                        </form>

                        @guest
                            <p class="small text-muted mb-3">
                                <i class="fas fa-info-circle me-1"></i>
                                You'll be asked to <a href="{{ route('login') }}">sign in</a> before adding items to your cart.
                            </p>
                        @endguest

                        <div class="border-top pt-3 d-flex flex-wrap gap-4 small text-secondary">
                            <span><i class="fas fa-truck me-2" style="color: var(--brand);"></i>Free shipping over $250</span>
                            <span><i class="fas fa-shield-alt me-2" style="color: var(--brand);"></i>2-year warranty</span>
                            <span><i class="fas fa-undo me-2" style="color: var(--brand);"></i>30-day returns</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($relatedProducts->isNotEmpty())
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h4 fw-bold mb-0">Related Hardware</h2>
                        <a href="{{ route('shop') }}" class="small fw-semibold">View all &rarr;</a>
                    </div>
                    <div class="row g-4">
                        @foreach($relatedProducts as $related)
                            <div class="col-12 col-sm-6 col-lg-3">
                                @include('front.partials.product_card', ['product' => $related])
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
