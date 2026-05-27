@extends('layouts.app')
@section('title', 'Shopping Cart')

@section('content')
<div class="section-sm">
<div class="container">
    <h1 class="text-3xl font-bold text-navy mb-8">Shopping Cart</h1>

    @if($items->count())
    <div class="cart-layout">
        {{-- Items --}}
        <div>
            <div class="cart-table-wrap">
                <div class="cart-table-head">
                    <span>Product</span>
                    <span>Price</span>
                    <span>Quantity</span>
                    <span>Total</span>
                    <span></span>
                </div>

                @foreach($items as $item)
                <div class="cart-item">
                    <div class="cart-item-product">
                        <img src="{{ $item->product->main_image ? asset('storage/'.$item->product->main_image) : asset('assets/images/placeholder.jpg') }}"
                             alt="{{ $item->product->name }}" class="cart-item-image">
                        <div>
                            <a href="{{ route('products.show', $item->product->slug) }}" class="cart-item-name">{{ $item->product->name }}</a>
                            <div class="cart-item-category">{{ $item->product->category->name }}</div>
                        </div>
                    </div>
                    <div class="cart-item-price">₦{{ number_format($item->product->price) }}</div>
                    <div>
                        <form method="POST" action="{{ route('cart.update') }}" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                            <div class="cart-qty-control">
                                <button type="button" class="cart-qty-btn"
                                    onclick="this.nextElementSibling.stepDown();this.closest('form').submit()">−</button>
                                <input type="number" name="quantity" class="cart-qty-input"
                                    value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}"
                                    onchange="this.closest('form').submit()">
                                <button type="button" class="cart-qty-btn"
                                    onclick="this.previousElementSibling.stepUp();this.closest('form').submit()">+</button>
                            </div>
                        </form>
                    </div>
                    <div class="cart-item-total">₦{{ number_format($item->product->price * $item->quantity) }}</div>
                    <form method="POST" action="{{ route('cart.remove') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                        <button type="submit" class="cart-remove-btn" title="Remove">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>

            <div class="flex justify-between mt-6">
                <a href="{{ route('products.index') }}" class="btn btn-outline">← Continue Shopping</a>
            </div>
        </div>

        {{-- Summary --}}
        <div class="cart-summary">
            <h3 class="cart-summary-title">Order Summary</h3>

            @if($shipping == 0)
            <div class="cart-shipping-notice">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                You qualify for free delivery!
            </div>
            @endif

            <div class="cart-coupon-wrap">
                <input type="text" id="couponInput" class="form-input" placeholder="Coupon code">
                <button class="btn btn-outline" onclick="applyCoupon()">Apply</button>
            </div>

            <div class="cart-summary-line"><span>Subtotal</span><span>₦{{ number_format($subtotal) }}</span></div>
            <div class="cart-summary-line"><span>Shipping</span><span>{{ $shipping > 0 ? '₦'.number_format($shipping) : 'Free' }}</span></div>
            <div class="cart-summary-line" id="discountLine" style="display:none;color:var(--color-success)">
                <span>Discount</span><span id="discountAmount">—</span>
            </div>
            <div class="cart-summary-total">
                <span>Total</span>
                <span>₦{{ number_format($total) }}</span>
            </div>

            <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-full btn-lg mt-4">
                Proceed to Checkout →
            </a>

            <div class="flex items-center justify-center gap-3 mt-4" style="font-size:var(--text-xs);color:var(--color-text-muted)">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Secured by Paystack
            </div>
        </div>
    </div>
    @else
    <div class="empty-state">
        <div class="empty-state-icon">🛒</div>
        <div class="empty-state-title">Your cart is empty</div>
        <div class="empty-state-text">Looks like you haven't added anything yet. Start shopping!</div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">Browse Products</a>
    </div>
    @endif
</div>
</div>
@endsection
