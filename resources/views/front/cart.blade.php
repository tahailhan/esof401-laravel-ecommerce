@extends('layouts.home')

@section('title', 'Shopping Cart — Electro Store')

@section('content')
    <section class="bg-white border-bottom py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-4">Shopping Cart</h1>

            @if($cartItems->count() > 0)
                @php
                    $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);
                    $shipping = $subtotal >= 250 ? 0.00 : 4.00;
                @endphp
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="surface-panel overflow-hidden">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead style="background-color: var(--surface-subtle);">
                                        <tr class="small text-secondary">
                                            <th class="ps-4 py-3">Product</th>
                                            <th class="text-center py-3">Unit Price</th>
                                            <th class="text-center py-3">Quantity</th>
                                            <th class="text-end py-3">Total</th>
                                            <th class="pe-4 py-3 text-end">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($cartItems as $item)
                                            @php $lineTotal = $item->price * $item->quantity; @endphp
                                            <tr>
                                                <td class="ps-4 py-3">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="{{ $item->product ? $item->product->imageUrl() : asset('assets/img/products/probook-14.jpg') }}"
                                                             alt="{{ $item->product->title ?? 'Product' }}"
                                                             class="rounded-3 border flex-shrink-0"
                                                             style="width: 72px; height: 54px; object-fit: cover;">
                                                        <div>
                                                            @if($item->product)
                                                                <a href="{{ route('product.detail', $item->product->id) }}" class="fw-semibold text-dark text-decoration-none">
                                                                    {{ $item->product->title }}
                                                                </a>
                                                                <div class="small text-muted">{{ $item->product->category->title ?? 'Electronics' }}</div>
                                                            @else
                                                                <span class="text-muted">Product unavailable</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="text-center tabular-nums text-secondary">${{ number_format($item->price, 2) }}</td>
                                                <td class="text-center" style="width: 145px;">
                                                    <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex align-items-center justify-content-center gap-1 m-0">
                                                        @csrf
                                                        <input type="number" name="quantity" class="form-control form-control-sm text-center tabular-nums" value="{{ $item->quantity }}" min="1" style="width: 64px;">
                                                        <button type="submit" class="btn btn-sm btn-ink-outline px-2 py-1" title="Update quantity"><i class="fas fa-sync-alt"></i></button>
                                                    </form>
                                                </td>
                                                <td class="text-end fw-bold tabular-nums">${{ number_format($lineTotal, 2) }}</td>
                                                <td class="pe-4 text-end">
                                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" class="m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2 py-1" title="Remove item">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="surface-panel p-4">
                            <h2 class="h5 fw-bold mb-3">Order Summary</h2>
                            <div class="d-flex justify-content-between mb-2 small text-secondary tabular-nums">
                                <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                                <span>${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 small text-secondary tabular-nums">
                                <span>Estimated Shipping</span>
                                <span>{{ $shipping === 0.0 ? 'Free' : '$' . number_format($shipping, 2) }}</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between align-items-baseline mb-4 tabular-nums">
                                <span class="fw-bold">Estimated Total</span>
                                <span class="fs-4 fw-bold" style="color: var(--ink-primary);">${{ number_format($subtotal + $shipping, 2) }}</span>
                            </div>
                            <a href="{{ route('checkout') }}" class="btn btn-brand w-100 py-2 mb-2">
                                Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                            <a href="{{ route('shop') }}" class="btn btn-ink-outline w-100 py-2">Continue Shopping</a>
                        </div>
                    </div>
                </div>
            @else
                <div class="surface-panel p-5 text-center mx-auto" style="max-width: 520px;">
                    <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                    <h2 class="h4 fw-bold mb-2">Your cart is empty</h2>
                    <p class="text-secondary mb-4">Add laptops, smartphones, headphones, or 4K monitors from the catalog to begin checkout.</p>
                    <a href="{{ route('shop') }}" class="btn btn-brand px-4">Explore Catalog</a>
                </div>
            @endif
        </div>
    </section>
@endsection
