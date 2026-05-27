<div class="product-card">
    <a href="{{ route('products.show', $product->slug) }}" class="product-card-image-wrap">
        <img
            src="{{ $product->main_image ? asset('storage/' . $product->main_image) : asset('assets/images/placeholder.jpg') }}"
            alt="{{ $product->name }}"
            class="product-card-image"
            loading="lazy"
        >
        <div class="product-card-badges">
            @if($product->discount_percent)
                <span class="product-card-badge-sale">-{{ $product->discount_percent }}%</span>
            @endif
            @if($product->is_featured)
                <span class="product-card-badge-featured">Featured</span>
            @endif
            @if($product->created_at->diffInDays() < 14)
                <span class="product-card-badge-new">New</span>
            @endif
        </div>
        @auth
        <form method="POST" action="{{ route('customer.wishlist.toggle') }}" class="product-card-wishlist" onclick="event.preventDefault();this.submit()">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
        </form>
        @endauth
    </a>
    <div class="product-card-body">
        <div class="product-card-category">{{ $product->category->name ?? '' }}</div>
        <a href="{{ route('products.show', $product->slug) }}" class="product-card-name">{{ $product->name }}</a>
        <div class="product-card-rating">
            <div class="product-card-stars">
                @for($i = 1; $i <= 5; $i++)
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" class="{{ $i <= round($product->averageRating()) ? '' : 'empty' }}"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                @endfor
            </div>
            <span class="product-card-rating-count">({{ $product->reviews->count() }})</span>
        </div>
        <div class="product-card-footer">
            <div class="product-card-price">
                <span class="product-card-current-price">₦{{ number_format($product->price) }}</span>
                @if($product->compare_price)
                    <span class="product-card-compare-price">₦{{ number_format($product->compare_price) }}</span>
                @endif
            </div>
            @auth
            <form method="POST" action="{{ route('cart.add') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="product-card-add-btn" title="Add to cart" {{ !$product->isInStock() ? 'disabled' : '' }}>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="product-card-add-btn" title="Sign in to add">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            </a>
            @endauth
        </div>
    </div>
</div>
