@extends('layouts.app')
@section('title', 'My Orders')

@section('content')
<div class="section-sm">
<div class="container">
    <div class="dashboard-layout">
        <aside>
            @include('customer._sidebar')
        </aside>
        <div>
            <h2 class="text-2xl font-bold text-navy mb-6">My Orders</h2>
            @forelse($orders as $order)
            <div class="order-card">
                <div class="order-card-header">
                    <div>
                        <div class="order-card-number">{{ $order->order_number }}</div>
                        <div class="order-card-date">{{ $order->created_at->format('M d, Y · h:i A') }} · {{ $order->items->count() }} item(s)</div>
                    </div>
                    <span class="badge badge-{{ match($order->status) {
                        'delivered'=>'success','cancelled'=>'danger','shipped'=>'info','pending'=>'warning',default=>'gray'
                    } }}">{{ $order->status_label }}</span>
                </div>
                <div class="order-card-items">
                    @foreach($order->items->take(4) as $item)
                        <img src="{{ $item->product_image ? asset('storage/'.$item->product_image) : asset('assets/images/placeholder.jpg') }}"
                             alt="{{ $item->product_name }}" class="order-card-item-img">
                    @endforeach
                    @if($order->items->count() > 4)
                        <div class="order-card-item-more">+{{ $order->items->count() - 4 }}</div>
                    @endif
                </div>
                <div class="order-card-footer">
                    <span class="order-card-total">₦{{ number_format($order->total) }}</span>
                    <div class="flex gap-2">
                        @if($order->canBeCancelled())
                        <form method="POST" action="{{ route('customer.orders.cancel', $order->order_number) }}"
                              onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-sm" style="color:var(--color-danger);border-color:var(--color-danger)">Cancel</button>
                        </form>
                        @endif
                        <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <div class="empty-state-title">No orders yet</div>
                <div class="empty-state-text">You haven't placed any orders yet.</div>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Start Shopping</a>
            </div>
            @endforelse
            {{ $orders->links() }}
        </div>
    </div>
</div>
</div>
@endsection
