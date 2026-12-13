@extends('layouts.home')

@section('title', ($selectedCategory ? $selectedCategory->title . ' — ' : 'Shop Catalog — ') . 'Electro Store')

@section('content')
    <section class="bg-white border-bottom py-4">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $selectedCategory->title ?? 'All Products' }}</li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <h1 class="h2 fw-bold mb-1">
                        @if($searchQuery)
                            Search results for "{{ $searchQuery }}"
                        @elseif($selectedCategory)
                            {{ $selectedCategory->title }}
                        @else
                            All Electronics
                        @endif
                    </h1>
                    <p class="text-secondary mb-0 tabular-nums">{{ $products->count() }} {{ Str::plural('product', $products->count()) }} available</p>
                </div>

                <form action="{{ route('shop') }}" method="GET" class="d-flex align-items-center gap-2">
                    @if($activeCategory)
                        <input type="hidden" name="category" value="{{ $activeCategory }}">
                    @endif
                    @if($searchQuery)
                        <input type="hidden" name="q" value="{{ $searchQuery }}">
                    @endif
                    <label for="shopSort" class="small text-secondary text-nowrap mb-0">Sort by</label>
                    <select id="shopSort" name="sort" class="form-select form-select-sm rounded-pill px-3" onchange="this.form.submit()">
                        <option value="newest" {{ $activeSort === 'newest' ? 'selected' : '' }}>Featured</option>
                        <option value="price_asc" {{ $activeSort === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="discount" {{ $activeSort === 'discount' ? 'selected' : '' }}>Biggest Savings</option>
                    </select>
                </form>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <aside class="col-lg-3">
                    <div class="surface-panel p-4">
                        <h2 class="h6 fw-bold mb-3">Categories</h2>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('shop', array_filter(['q' => $searchQuery ?: null, 'sort' => $activeSort !== 'newest' ? $activeSort : null])) }}"
                               class="cat-chip justify-content-between {{ !$activeCategory ? 'active' : '' }}">
                                <span>All Products</span>
                                <span class="chip-count tabular-nums">{{ $categories->sum('products_count') }}</span>
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('shop', array_filter(['category' => $cat->id, 'q' => $searchQuery ?: null, 'sort' => $activeSort !== 'newest' ? $activeSort : null])) }}"
                                   class="cat-chip justify-content-between {{ (string) $activeCategory === (string) $cat->id ? 'active' : '' }}">
                                    <span>{{ $cat->title }}</span>
                                    <span class="chip-count tabular-nums">{{ $cat->products_count ?? 0 }}</span>
                                </a>
                            @endforeach
                        </div>

                        @if($activeCategory || $searchQuery)
                            <hr class="my-4">
                            <a href="{{ route('shop') }}" class="btn btn-ink-outline w-100 btn-sm">Clear All Filters</a>
                        @endif
                    </div>
                </aside>

                <div class="col-lg-9">
                    @if($products->isEmpty())
                        <div class="surface-panel p-5 text-center">
                            <h2 class="h4 fw-bold mb-2">No matching products found</h2>
                            <p class="text-secondary mb-4">Try another search keyword or switch back to the full catalog.</p>
                            <a href="{{ route('shop') }}" class="btn btn-brand">Reset Filters</a>
                        </div>
                    @else
                        <div class="row g-4">
                            @foreach($products as $product)
                                <div class="col-12 col-sm-6 col-xl-4">
                                    @include('front.partials.product_card', ['product' => $product])
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
