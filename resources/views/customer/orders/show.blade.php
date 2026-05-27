@extends('layouts.app')
@section('title', 'Order '.$order->order_number)

@section('content')
<div class="section-sm">
<div class="container">
    <nav class="breadcrumb mb-6">
        <a href="{{ route('customer.dashboard') }}">Account</a>
        <span class="breadcrumb-sep">/</span>
        <a href="{{ route('customer.orders.index') }}">Orders</a>
        <span class="breadcrumb-sep">/</span>
        <span>{{ $order->order_number }}</span>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-navy">Order {{ $order->order_number }}</h2>
        <span class="badge badge-{{ match($order->status) {
            'delivered'=>'success','cancelled'=>'danger','shipped'=>'info','pending'=>'warning',default=>'gray'
        } }}" style="font-size:var(--text-sm);padding:var(--sp-2) var(--sp-4)">{{ $order->status_label }}</span>
    </div>

    {{-- Tracking --}}
    @if(!in_array($order->status, ['cancelled','refunded']))
    <div class="card card-body mb-6">
        <h3 class="font-semi text-navy mb-6">Order Progress</h3>
        <div class="order-tracking">
            <div class="tracking-steps">
                @php
                    $steps = ['pending'=>'Placed','confirmed'=>'Confirmed','processing'=>'Processing','shipped'=>'Shipped','delivered'=>'Delivered'];
                    $statuses = array_keys($steps);
                    $currentIdx = array_search($order->status, $statuses) ?? 0;
                @endphp
                @foreach($steps as $key => $label)
                @php $idx = array_search($key, $statuses); @endphp
                <div class="tracking-step {{ $idx < $currentIdx ? 'done' : ($idx === $currentIdx ? 'active' : '') }}">
                    <div class="tracking-step-dot">
                        @if($idx < $currentIdx)
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        @endif
                    </div>
                    <div class="tracking-step-label">{{ $label }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="admin-grid-2">
        {{-- Items --}}
        <div class="admin-card">
            <div class="admin-card-header"><span class="admin-card-title">Items Ordered</span></div>
            <div class="admin-card-body">
                @foreach($order->items as $item)
                <div class="flex items-center gap-4 mb-4 pb-4" style="border-bottom:1px solid var(--color-border)">
                    <img src="{{ $item->product_image ? asset('storage/'.$item->product_image) : asset('assets/images/placeholder.jpg') }}"
                         alt="{{ $item->product_name }}" style="width:60px;height:60px;border-radius:var(--radius-md);object-fit:cover;border:1px solid var(--color-border)">
                    <div class="flex-1">
                        <div class="font-medium text-navy">{{ $item->product_name }}</div>
                        <div class="text-sm text-secondary">Qty: {{ $item->quantity }} × ₦{{ number_format($item->price) }}</div>
                    </div>
                    <div class="font-semi text-navy">₦{{ number_format($item->total) }}</div>
                </div>
                @endforeach
                <div class="flex justify-between text-sm text-secondary py-2"><span>Subtotal</span><span>₦{{ number_format($order->subtotal) }}</span></div>
                @if($order->discount > 0)
                <div class="flex justify-between text-sm py-2" style="color:var(--color-success)"><span>Discount</span><span>-₦{{ number_format($order->discount) }}</span></div>
                @endif
                <div class="flex justify-between text-sm text-secondary py-2"><span>Shipping</span><span>{{ $order->shipping > 0 ? '₦'.number_format($order->shipping) : 'Free' }}</span></div>
                <div class="flex justify-between font-bold text-navy pt-3" style="font-size:var(--text-lg);border-top:2px solid var(--color-border);margin-top:var(--sp-2)">
                    <span>Total</span><span>₦{{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        {{-- Details --}}
        <div>
            <div class="admin-card mb-4">
                <div class="admin-card-header"><span class="admin-card-title">Shipping Address</span></div>
                <div class="admin-card-body text-sm text-secondary" style="line-height:1.8">
                    @php $addr = $order->shipping_address; @endphp
                    <strong class="text-navy">{{ $addr['first_name'] }} {{ $addr['last_name'] }}</strong><br>
                    {{ $addr['address_line1'] }}<br>
                    @if(!empty($addr['address_line2'])){{ $addr['address_line2'] }}<br>@endif
                    {{ $addr['city'] }}, {{ $addr['state'] }}<br>
                    {{ $addr['country'] ?? 'Nigeria' }}<br>
                    @if(!empty($addr['phone']))<strong>Tel:</strong> {{ $addr['phone'] }}@endif
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header"><span class="admin-card-title">Payment</span></div>
                <div class="admin-card-body">
                    @if($order->payment)
                    <div class="flex justify-between text-sm mb-2"><span class="text-secondary">Method</span><span>{{ ucfirst($order->payment->gateway) }}</span></div>
                    <div class="flex justify-between text-sm mb-2"><span class="text-secondary">Reference</span><span class="text-xs font-mono">{{ $order->payment->reference }}</span></div>
                    <div class="flex justify-between text-sm"><span class="text-secondary">Status</span>
                        <span class="badge badge-{{ $order->payment->status === 'success' ? 'success' : 'danger' }}">{{ ucfirst($order->payment->status) }}</span>
                    </div>
                    @else
                    <p class="text-secondary text-sm">Payment pending.</p>
                    @endif
                </div>
            </div>

            @if($order->canBeCancelled())
            <form method="POST" action="{{ route('customer.orders.cancel', $order->order_number) }}"
                  onsubmit="return confirm('Are you sure you want to cancel this order?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-full">Cancel Order</button>
            </form>
            @endif
        </div>
    </div>
</div>
</div>
@endsection
