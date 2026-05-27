@extends('layouts.app')
@section('title', 'My Account')

@section('content')
<div class="section-sm">
<div class="container">
    <div class="dashboard-layout">

        {{-- Sidebar --}}
        <aside>
            <div class="dashboard-user-card">
                <div class="dashboard-user-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <div class="dashboard-user-name">{{ $user->name }}</div>
                <div class="dashboard-user-email">{{ $user->email }}</div>
            </div>
            <nav class="dashboard-nav">
                <a href="{{ route('customer.dashboard') }}" class="dashboard-nav-item active">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('customer.orders.index') }}" class="dashboard-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    My Orders
                </a>
                <a href="{{ route('customer.wishlist.index') }}" class="dashboard-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 20.364l-7.682-7.682a4.5 4.5 0 010-6.364z"/></svg>
                    Wishlist
                </a>
                <a href="{{ route('customer.addresses.index') }}" class="dashboard-nav-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Addresses
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dashboard-nav-item" style="width:100%;text-align:left;border:none;background:none;cursor:pointer;color:var(--color-danger)">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Sign Out
                    </button>
                </form>
            </nav>
        </aside>

        {{-- Main --}}
        <div>
            <h2 class="text-2xl font-bold text-navy mb-6">Welcome back, {{ Str::words($user->name, 1, '') }}!</h2>

            {{-- Stats --}}
            <div class="dashboard-stats mb-8">
                <div class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ $totalOrders }}</div>
                    <div class="dashboard-stat-label">Total Orders</div>
                </div>
                <div class="dashboard-stat">
                    <div class="dashboard-stat-value">₦{{ number_format($totalSpent) }}</div>
                    <div class="dashboard-stat-label">Total Spent</div>
                </div>
                <div class="dashboard-stat">
                    <div class="dashboard-stat-value">{{ $wishlistCount }}</div>
                    <div class="dashboard-stat-label">Wishlist Items</div>
                </div>
            </div>

            {{-- Recent Orders --}}
            <div class="admin-card">
                <div class="admin-card-header">
                    <span class="admin-card-title">Recent Orders</span>
                    <a href="{{ route('customer.orders.index') }}" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="admin-card-body">
                    @forelse($recentOrders as $order)
                    <div class="order-card">
                        <div class="order-card-header">
                            <div>
                                <div class="order-card-number">{{ $order->order_number }}</div>
                                <div class="order-card-date">{{ $order->created_at->format('M d, Y') }}</div>
                            </div>
                            <span class="badge badge-{{ match($order->status) {
                                'delivered' => 'success', 'cancelled' => 'danger',
                                'shipped'   => 'info',    'pending'   => 'warning',
                                default     => 'gray'
                            } }}">{{ $order->status_label }}</span>
                        </div>
                        <div class="order-card-items">
                            @foreach($order->items->take(3) as $item)
                                <img src="{{ $item->product_image ? asset('storage/'.$item->product_image) : asset('assets/images/placeholder.jpg') }}"
                                     alt="{{ $item->product_name }}" class="order-card-item-img">
                            @endforeach
                            @if($order->items->count() > 3)
                                <div class="order-card-item-more">+{{ $order->items->count() - 3 }}</div>
                            @endif
                        </div>
                        <div class="order-card-footer">
                            <span class="order-card-total">₦{{ number_format($order->total) }}</span>
                            <a href="{{ route('customer.orders.show', $order->order_number) }}" class="btn btn-outline btn-sm">View Details</a>
                        </div>
                    </div>
                    @empty
                    <div class="empty-state" style="padding:var(--sp-8) 0">
                        <div class="empty-state-icon">📦</div>
                        <div class="empty-state-title">No orders yet</div>
                        <div class="empty-state-text">Start shopping to see your orders here.</div>
                        <a href="{{ route('products.index') }}" class="btn btn-primary">Shop Now</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</div>
</div>
@endsection
