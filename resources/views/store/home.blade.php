@extends('layouts.app')
@section('title', 'PTO Stores — Premium Online Shopping')

@section('content')
{{-- Hero --}}
<section class="hero">
    <div class="container">
        <div class="hero-inner">
            <div class="hero-content">
                <div class="hero-tag">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Nigeria's Premium Online Store
                </div>
                <h1 class="hero-title">Shop <span>Smarter</span>,<br>Live Better</h1>
                <p class="hero-desc">Discover thousands of premium products — from electronics to fashion — delivered fast to your door across Nigeria.</p>
                <div class="hero-actions">
                    <a href="{{ route('products.index') }}" class="btn btn-lg hero-btn-primary">Shop Now</a>
                    <a href="{{ route('products.index', ['is_featured' => 1]) }}" class="btn btn-lg hero-btn-secondary">View Deals</a>
                </div>
                <div class="hero-stats">
                    <div><div class="hero-stat-number">10k+</div><div class="hero-stat-label">Products</div></div>
                    <div><div class="hero-stat-number">50k+</div><div class="hero-stat-label">Customers</div></div>
                    <div><div class="hero-stat-number">4.9★</div><div class="hero-stat-label">Rating</div></div>
                </div>
            </div>
            <div class="hero-image-wrap">
                <div class="hero-image-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" fill="none" viewBox="0 0 24 24" stroke="rgba(255,255,255,0.15)"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Categories --}}
@if($categories->count())
<section class="section-sm">
    <div class="container">
        <div class="flex items-center justify-between mb-8">
            <div class="section-header" style="margin-bottom:0">
                <h2 class="section-title">Shop by Category</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="category-grid">
            @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="category-card">
                <div class="category-card-icon">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}">
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" viewBox="0 0 24 24" stroke="var(--color-navy)"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    @endif
                </div>
                <div class="category-card-name">{{ $category->name }}</div>
                <div class="category-card-count">{{ $category->products_count }} items</div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Featured Products --}}
@if($featured->count())
<section class="section" style="background:var(--color-bg-page)">
    <div class="container">
        <div class="flex items-center justify-between mb-8">
            <div class="section-header" style="margin-bottom:0">
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle">Handpicked top picks just for you</p>
            </div>
            <a href="{{ route('products.index', ['is_featured' => 1]) }}" class="btn btn-outline btn-sm">See All</a>
        </div>
        <div class="product-grid">
            @foreach($featured as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- New Arrivals --}}
@if(!empty($newArrivals))
<section class="section">
    <div class="container">
        <div class="flex items-center justify-between mb-8">
            <div class="section-header" style="margin-bottom:0">
                <h2 class="section-title">New Arrivals</h2>
                <p class="section-subtitle">Fresh products just landed</p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="btn btn-outline btn-sm">See All</a>
        </div>
        <div class="product-grid">
            @foreach($newArrivals as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Promo banner --}}
<section class="section-sm" style="background:var(--color-navy)">
    <div class="container" style="text-align:center;padding:var(--sp-16) var(--sp-6)">
        <p style="font-size:var(--text-sm);color:#64A8FF;font-weight:var(--font-semi);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:var(--sp-3)">Limited Time Offer</p>
        <h2 style="font-size:var(--text-4xl);font-weight:var(--font-bold);color:#fff;margin-bottom:var(--sp-4)">Free Delivery on Orders Over ₦50,000</h2>
        <p style="color:rgba(255,255,255,0.65);margin-bottom:var(--sp-8);font-size:var(--text-lg)">Shop now and get your order delivered for free anywhere in Nigeria.</p>
        <a href="{{ route('products.index') }}" class="btn btn-lg" style="background:#fff;color:var(--color-navy);border:none">Start Shopping</a>
    </div>
</section>
@endsection
