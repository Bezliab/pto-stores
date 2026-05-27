@extends('layouts.app')
@section('title', 'All Products')

@section('content')
<div class="section-sm">
<div class="container">
    {{-- Breadcrumb --}}
    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="breadcrumb-sep">/</span>
        <span>Products</span>
        @if(!empty($filters['category']))<span class="breadcrumb-sep">/</span><span>{{ ucfirst(str_replace('-', ' ', $filters['category'])) }}</span>@endif
    </nav>

    <div class="products-layout">
        {{-- Filters --}}
        <aside class="filter-sidebar">
            <form method="GET" action="{{ route('products.index') }}" id="filterForm">
                <div class="filter-card" style="margin-bottom:var(--sp-4)">
                    <div class="filter-title">Categories</div>
                    <ul class="filter-list">
                        <li class="filter-item {{ empty($filters['category']) ? 'active' : '' }}">
                            <a href="{{ route('products.index', array_merge($filters, ['category' => null])) }}">All Categories</a>
                        </li>
                        @foreach($categories as $cat)
                        <li class="filter-item {{ ($filters['category'] ?? '') === $cat->slug ? 'active' : '' }}">
                            <a href="{{ route('products.index', array_merge($filters, ['category' => $cat->slug])) }}">
                                {{ $cat->name }} <span style="color:var(--color-text-muted)">({{ $cat->products_count }})</span>
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="filter-card" style="margin-bottom:var(--sp-4)">
                    <div class="filter-title">Price Range (₦)</div>
                    <div class="filter-price-inputs">
                        <input type="number" name="min_price" class="form-input" placeholder="Min" value="{{ $filters['min_price'] ?? '' }}">
                        <input type="number" name="max_price" class="form-input" placeholder="Max" value="{{ $filters['max_price'] ?? '' }}">
                    </div>
                    @if(!empty($filters['category']))<input type="hidden" name="category" value="{{ $filters['category'] }}">@endif
                    <button type="submit" class="btn btn-primary btn-full" style="margin-top:var(--sp-3)">Apply</button>
                </div>

                <div class="filter-card">
                    <div class="filter-title">Sort By</div>
                    <ul class="filter-list">
                        @foreach(['newest' => 'Newest First', 'price_asc' => 'Price: Low to High', 'price_desc' => 'Price: High to Low', 'name' => 'Name A-Z'] as $val => $label)
                        <li class="filter-item {{ ($filters['sort'] ?? 'newest') === $val ? 'active' : '' }}">
                            <a href="{{ route('products.index', array_merge($filters, ['sort' => $val])) }}">{{ $label }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </form>
        </aside>

        {{-- Products --}}
        <div>
            <div class="flex items-center justify-between mb-6">
                <p class="text-secondary text-sm">{{ $products->total() }} products found</p>
                @if(!empty($filters['search']))
                    <p class="text-sm">Results for: <strong>"{{ $filters['search'] }}"</strong></p>
                @endif
            </div>

            @if($products->count())
                <div class="product-grid">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="pagination">
                    {{ $products->links('components.pagination') }}
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state-icon">📦</div>
                    <div class="empty-state-title">No products found</div>
                    <div class="empty-state-text">Try adjusting your filters or search terms.</div>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Clear Filters</a>
                </div>
            @endif
        </div>
    </div>
</div>
</div>
@endsection
