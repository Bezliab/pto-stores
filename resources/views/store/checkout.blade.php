@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="section-sm">
<div class="container">
    <h1 class="text-3xl font-bold text-navy mb-8">Checkout</h1>

    <form method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <div class="checkout-layout">
            {{-- Left: Address + Notes --}}
            <div>
                {{-- Saved addresses --}}
                @if($addresses->count())
                <div class="checkout-section">
                    <div class="checkout-section-title">
                        <span class="checkout-section-num">1</span>
                        Delivery Address
                    </div>
                    <div class="address-picker">
                        @foreach($addresses as $address)
                        <label class="address-option {{ $address->is_default ? 'selected' : '' }}">
                            <input type="radio" name="selected_address" value="{{ $address->id }}"
                                {{ $address->is_default ? 'checked' : '' }}
                                onchange="fillAddress({{ json_encode($address) }})">
                            <div>
                                <div class="address-option-label">{{ $address->label }} — {{ $address->full_name }}</div>
                                <div class="address-option-detail">
                                    {{ $address->address_line1 }}, {{ $address->city }}, {{ $address->state }}
                                    @if($address->phone) · {{ $address->phone }}@endif
                                </div>
                            </div>
                        </label>
                        @endforeach
                        <label class="address-option">
                            <input type="radio" name="selected_address" value="new" onchange="showNewAddress()">
                            <div>
                                <div class="address-option-label">+ Add a new address</div>
                            </div>
                        </label>
                    </div>
                </div>
                @endif

                {{-- Address form --}}
                <div class="checkout-section" id="addressForm">
                    @if(!$addresses->count())
                    <div class="checkout-section-title">
                        <span class="checkout-section-num">1</span>
                        Delivery Address
                    </div>
                    @endif
                    <div class="card card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-input" value="{{ old('first_name') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-input" value="{{ old('last_name') }}" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-input" value="{{ old('email', auth()->user()->email) }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Phone *</label>
                                <input type="tel" name="phone" class="form-input" value="{{ old('phone', auth()->user()->phone) }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Address Line 1 *</label>
                            <input type="text" name="address_line1" class="form-input" value="{{ old('address_line1') }}" placeholder="Street address, house number" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Address Line 2</label>
                            <input type="text" name="address_line2" class="form-input" value="{{ old('address_line2') }}" placeholder="Apartment, suite, landmark (optional)">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">City *</label>
                                <input type="text" name="city" class="form-input" value="{{ old('city') }}" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">State *</label>
                                <input type="text" name="state" class="form-input" value="{{ old('state') }}" placeholder="e.g. Lagos" required>
                            </div>
                        </div>
                        <label class="filter-item" style="gap:var(--sp-2)">
                            <input type="checkbox" name="save_address" value="1" style="accent-color:var(--color-navy)">
                            <span class="text-sm">Save this address for future orders</span>
                        </label>
                    </div>
                </div>

                {{-- Coupon + Notes --}}
                <div class="checkout-section">
                    <div class="checkout-section-title">
                        <span class="checkout-section-num">2</span>
                        Coupon & Notes
                    </div>
                    <div class="card card-body">
                        <div class="form-group">
                            <label class="form-label">Coupon Code</label>
                            <div class="cart-coupon-wrap">
                                <input type="text" name="coupon_code" class="form-input" placeholder="Enter code if you have one" value="{{ old('coupon_code') }}">
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label class="form-label">Order Notes</label>
                            <textarea name="notes" class="form-textarea" placeholder="Special instructions for your order...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Payment --}}
                <div class="checkout-section">
                    <div class="checkout-section-title">
                        <span class="checkout-section-num">3</span>
                        Payment
                    </div>
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="paystack" checked style="accent-color:var(--color-navy)">
                            <div>
                                <div class="payment-option-label">Paystack</div>
                                <div class="payment-option-desc">Pay securely with card, bank transfer or USSD</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="checkout-summary">
                <div class="checkout-summary-title">Order Summary</div>
                <div class="checkout-summary-items">
                    @foreach($cart['items'] as $item)
                    <div class="checkout-summary-item">
                        <div style="position:relative">
                            <img src="{{ $item->product->main_image ? asset('storage/'.$item->product->main_image) : asset('assets/images/placeholder.jpg') }}"
                                 alt="{{ $item->product->name }}" class="checkout-summary-item-image">
                            <span class="checkout-item-qty-badge">{{ $item->quantity }}</span>
                        </div>
                        <div class="checkout-summary-item-name">{{ $item->product->name }}</div>
                        <div class="checkout-summary-item-price">₦{{ number_format($item->product->price * $item->quantity) }}</div>
                    </div>
                    @endforeach
                </div>
                <div class="checkout-line"><span>Subtotal</span><span>₦{{ number_format($cart['subtotal']) }}</span></div>
                <div class="checkout-line"><span>Shipping</span><span>{{ $cart['shipping'] > 0 ? '₦'.number_format($cart['shipping']) : 'Free' }}</span></div>
                <div class="checkout-total"><span>Total</span><span>₦{{ number_format($cart['total']) }}</span></div>
                <button type="submit" class="btn btn-primary btn-full btn-lg mt-4">
                    Place Order & Pay →
                </button>
                <p class="text-center mt-4" style="font-size:var(--text-xs);color:var(--color-text-muted)">
                    🔒 Your payment is encrypted and secure
                </p>
            </div>
        </div>
    </form>
</div>
</div>
@endsection
