@extends('layouts.app')
@section('title', $product->meta_title ?? $product->name)
@section('meta_description', $product->meta_description ?? $product->short_description)

@section('content')
<div class="section-sm">
<div class="container">
    <nav class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="breadcrumb-sep">/</span>
        <a href="{{ route('products.index') }}">Products</a>
        <span class="breadcrumb-sep">/</span>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
        <span class="breadcrumb-sep">/</span>
        <span class="truncate">{{ $product->name }}</span>
    </nav>

    <div class="product-detail-layout">
        {{-- Gallery --}}
        <div class="product-gallery">
            <div class="product-gallery-main">
                <img src="{{ !empty($product->images) ? asset('storage/' . $product->images[0]) : asset('assets/images/placeholder.jpg') }}" alt="{{ $product->name }}" id="mainImage">
            </div>
            @if(count($product->images ?? []) > 1)
            <div class="product-gallery-thumbs">
                @foreach($product->images as $i => $img)
                <div class="product-gallery-thumb {{ $i === 0 ? 'active' : '' }}" onclick="switchImage(this, '{{ asset('storage/' . $img) }}')">
                    <img src="{{ asset('storage/' . $img) }}" alt="{{ $product->name }} {{ $i+1 }}">
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="product-info">
            <div class="product-info-category">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            </div>
            <h1 class="product-info-title">{{ $product->name }}</h1>

            <div class="product-info-rating">
                <div class="product-stars-lg">
                    @for($i = 1; $i <= 5; $i++)
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="{{ $i <= round($product->averageRating()) ? '' : 'empty' }}"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                </div>
                <span class="text-secondary text-sm">{{ $product->averageRating() }} · {{ $reviews->total() }} reviews</span>
                <span class="{{ $product->isInStock() ? 'stock-in' : 'stock-out' }}">
                    {{ $product->isInStock() ? '● In Stock' : '● Out of Stock' }}
                </span>
            </div>

            <div class="product-info-price">
                <span class="product-info-price-current">₦{{ number_format($product->price) }}</span>
                @if($product->compare_price)
                    <span class="product-info-price-compare">₦{{ number_format($product->compare_price) }}</span>
                    <span class="product-info-price-discount">-{{ $product->discount_percent }}% OFF</span>
                @endif
            </div>

            <p class="product-info-desc">{{ $product->short_description ?? Str::limit($product->description, 200) }}</p>

            @auth
            <form method="POST" action="{{ route('cart.add') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <div class="product-qty-wrap">
                    <span class="product-qty-label">Qty:</span>
                    <div class="product-qty-control">
                        <button type="button" class="product-qty-btn" onclick="adjustQty(-1)">−</button>
                        <input type="number" name="quantity" id="qtyInput" class="product-qty-input" value="1" min="1" max="{{ $product->stock }}">
                        <button type="button" class="product-qty-btn" onclick="adjustQty(1)">+</button>
                    </div>
                </div>
                <div class="product-info-actions">
                    <button type="submit" class="btn btn-primary btn-lg" {{ !$product->isInStock() ? 'disabled' : '' }}>
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.5 6h13M10 21a1 1 0 110-2 1 1 0 010 2zm7 0a1 1 0 110-2 1 1 0 010 2z"/></svg>
                        Add to Cart
                    </button>
                    <form method="POST" action="{{ route('customer.wishlist.toggle') }}" style="display:contents">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <button type="submit" class="btn btn-outline btn-lg" title="Add to Wishlist">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
                        </button>
                    </form>
                </div>
            </form>
            @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-full">Sign In to Purchase</a>
            @endauth

            <div class="product-meta mt-6">
                <div class="product-meta-item"><span class="product-meta-label">SKU:</span><span class="product-meta-value">{{ $product->sku ?? 'N/A' }}</span></div>
                <div class="product-meta-item"><span class="product-meta-label">Category:</span><span class="product-meta-value">{{ $product->category->name }}</span></div>
                <div class="product-meta-item"><span class="product-meta-label">Stock:</span><span class="product-meta-value">{{ $product->stock }} units</span></div>
            </div>
        </div>
    </div>

    {{-- Description + Reviews tabs --}}
    <div class="card mt-8">
        <div class="card-body">
            <h3 class="text-xl font-semi text-navy mb-4">Description</h3>
            <div class="text-secondary" style="line-height:1.8;white-space:pre-line">{{ $product->description }}</div>
        </div>
    </div>

    {{-- Reviews --}}
    <div class="card mt-6">
        <div class="card-header">
            <h3 class="text-xl font-semi text-navy">Customer Reviews ({{ $reviews->total() }})</h3>
        </div>
        <div class="card-body">
            @forelse($reviews as $review)
            <div class="review-card">
                <div class="review-header">
                    <div>
                        <div class="review-author">{{ $review->user->name }}</div>
                        <div style="display:flex;gap:3px;margin-top:3px">
                            @for($i = 1; $i <= 5; $i++)
                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 20 20" style="fill:{{ $i <= $review->rating ? '#F59E0B' : '#E5E7EB' }}"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>
                    <div class="review-date">{{ $review->created_at->diffForHumans() }}</div>
                </div>
                <div class="review-title">{{ $review->title }}</div>
                <div class="review-body">{{ $review->body }}</div>
            </div>
            @empty
            <p class="text-secondary text-center" style="padding:var(--sp-8) 0">No reviews yet. Be the first!</p>
            @endforelse
            {{ $reviews->links() }}

            @auth
            <div class="review-form-card">
                <h4 class="font-semi text-navy mb-4">Write a Review</h4>
                <form method="POST" action="{{ route('products.reviews.store', $product->slug) }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Rating</label>
                        <select name="rating" class="form-select">
                            @for($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-input" placeholder="Summarize your review">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Review</label>
                        <textarea name="body" class="form-textarea" placeholder="Share your experience with this product..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Submit Review</button>
                </form>
            </div>
            @endauth
        </div>
    </div>

    {{-- Related --}}
    @if(!empty($related))
    <div class="section-sm">
        <h2 class="section-title mb-6">Related Products</h2>
        <div class="product-grid">
            @foreach($related as $rel)
                @include('components.product-card', ['product' => $rel])
            @endforeach
        </div>
    </div>
    @endif
</div>
</div>
@endsection
@push('scripts')
<script>
function switchImage(thumb, src) {
    document.getElementById('mainImage').src = src;
    document.querySelectorAll('.product-gallery-thumb').forEach(t => t.classList.remove('active'));
    thumb.classList.add('active');
}
function adjustQty(delta) {
    const input = document.getElementById('qtyInput');
    const val = Math.max(1, Math.min(parseInt(input.max), parseInt(input.value) + delta));
    input.value = val;
}
</script>
@endpush
