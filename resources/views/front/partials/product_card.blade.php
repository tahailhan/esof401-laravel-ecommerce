<article class="product-card">
    <a href="{{ route('product.detail', $product->id) }}" class="product-card-media d-block">
        <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy">
        @if($product->hasDiscount())
            <span class="badge-save tabular-nums">Save ${{ number_format($product->discount, 0) }}</span>
        @endif
        @if($product->stock > 0 && $product->stock <= 5)
            <span class="badge-low-stock tabular-nums">Only {{ $product->stock }} left</span>
        @elseif($product->stock <= 0)
            <span class="badge-low-stock">Out of stock</span>
        @endif
    </a>

    <div class="product-card-body">
        <div class="product-cat-label">{{ $product->category->title ?? 'Electronics' }}</div>
        <a href="{{ route('product.detail', $product->id) }}" class="product-title text-decoration-none">
            {{ $product->title }}
        </a>
        <p class="product-desc">{{ $product->description }}</p>

        <div class="mt-auto">
            <div class="d-flex align-items-baseline justify-content-between mb-3">
                <div class="d-flex align-items-baseline gap-2 tabular-nums">
                    <span class="price-current">${{ number_format($product->effectivePrice(), 2) }}</span>
                    @if($product->hasDiscount())
                        <span class="price-old">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>
                <span class="small tabular-nums {{ $product->stock > 5 ? 'text-success' : 'text-danger' }}">
                    {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Sold out' }}
                </span>
            </div>

            <div class="d-flex gap-2">
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-grow-1 m-0">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-brand w-100 py-2 px-3 small" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                        <i class="fas fa-shopping-bag me-1"></i> Add to Cart
                    </button>
                </form>
                <a href="{{ route('product.detail', $product->id) }}" class="btn btn-ink-outline py-2 px-3" title="View specifications" aria-label="View {{ $product->title }}">
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</article>
