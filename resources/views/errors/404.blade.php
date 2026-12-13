@extends('layouts.home')

@section('title', 'Page Not Found — Electro Store')

@section('content')
    <section class="py-5">
        <div class="container py-5 text-center">
            <div class="surface-panel p-5 mx-auto" style="max-width: 560px;">
                <div class="display-3 fw-bold tabular-nums mb-2" style="color: var(--brand);">404</div>
                <h1 class="h3 fw-bold mb-3">We couldn't find that product or page</h1>
                <p class="text-secondary mb-4">
                    The item you requested may have moved, sold out, or the URL contains a typo.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <a href="{{ route('home') }}" class="btn btn-brand">Back to Storefront</a>
                    <a href="{{ route('shop') }}" class="btn btn-ink-outline">Browse Full Catalog</a>
                </div>
            </div>
        </div>
    </section>
@endsection
