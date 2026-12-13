@extends('layouts.home')

@section('title', 'Checkout — Electro Store')

@section('content')
    <section class="bg-white border-bottom py-3">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart.index') }}">Cart</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <h1 class="h2 fw-bold mb-4">Checkout</h1>

            @if($errors->any())
                <div class="alert alert-danger rounded-3 mb-4">
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('place.order') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="surface-panel p-4">
                            <h2 class="h5 fw-bold mb-3">Shipping &amp; Billing Details</h2>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="chkName" class="form-label small fw-semibold">Full Name</label>
                                    <input id="chkName" type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name ?? '') }}" required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="chkEmail" class="form-label small fw-semibold">Email Address</label>
                                    <input id="chkEmail" type="email" name="email" class="form-control" value="{{ old('email', Auth::user()->email ?? '') }}" required>
                                </div>
                                <div class="col-12">
                                    <label for="chkAddress" class="form-label small fw-semibold">Street Address</label>
                                    <input id="chkAddress" type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="Maslak Mah. Söğütözü Sk." required>
                                </div>
                                <div class="col-sm-6">
                                    <label for="chkCity" class="form-label small fw-semibold">City</label>
                                    <input id="chkCity" type="text" name="city" class="form-control" value="{{ old('city', 'Istanbul') }}">
                                </div>
                                <div class="col-sm-6">
                                    <label for="chkPhone" class="form-label small fw-semibold">Phone</label>
                                    <input id="chkPhone" type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+90 5xx xxx xx xx">
                                </div>
                                <div class="col-sm-6">
                                    <label for="chkShipping" class="form-label small fw-semibold">Shipping Method</label>
                                    <select id="chkShipping" name="shipping_method" class="form-select">
                                        <option value="Standard">Standard Delivery ($4.00)</option>
                                        <option value="Pickup">Campus / Store Pickup (Free)</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="chkPayment" class="form-label small fw-semibold">Payment Method</label>
                                    <select id="chkPayment" name="payment_method" class="form-select">
                                        <option value="Direct Bank Transfer">Direct Bank Transfer</option>
                                        <option value="Cash on Delivery">Cash on Delivery</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="surface-panel p-4">
                            <h2 class="h5 fw-bold mb-3">Order Review</h2>
                            <div class="d-flex flex-column gap-3 mb-3">
                                @foreach($cartItems as $item)
                                    <div class="d-flex justify-content-between align-items-center gap-2 small">
                                        <div>
                                            <div class="fw-semibold text-dark">{{ $item->product->title }}</div>
                                            <div class="text-muted tabular-nums">Qty {{ $item->quantity }} &times; ${{ number_format($item->price, 2) }}</div>
                                        </div>
                                        <span class="fw-bold tabular-nums">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between small text-secondary mb-2 tabular-nums">
                                <span>Subtotal</span>
                                <span id="chkSubtotal" data-subtotal="{{ $subtotal }}">${{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="d-flex justify-content-between small text-secondary mb-3 tabular-nums">
                                <span>Shipping</span>
                                <span id="chkShipCost">$4.00</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-baseline mb-4 tabular-nums">
                                <span class="fw-bold">Order Total</span>
                                <span id="chkTotal" class="fs-4 fw-bold" style="color: var(--ink-primary);">${{ number_format($subtotal + 4.00, 2) }}</span>
                            </div>
                            <button type="submit" class="btn btn-brand w-100 py-2">
                                <i class="fas fa-lock me-2"></i> Place Order
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection

@section('scripts')
<script>
document.getElementById('chkShipping')?.addEventListener('change', function () {
    const subtotal = parseFloat(document.getElementById('chkSubtotal').dataset.subtotal || '0');
    const ship = this.value === 'Standard' ? 4.0 : 0.0;
    document.getElementById('chkShipCost').textContent = ship === 0 ? 'Free' : '$' + ship.toFixed(2);
    document.getElementById('chkTotal').textContent = '$' + (subtotal + ship).toFixed(2);
});
</script>
@endsection
