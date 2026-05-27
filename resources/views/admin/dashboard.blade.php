@extends('layouts.admin')
@section('page_title', 'Dashboard')

@section('content')
{{-- Stat cards --}}
<div class="admin-stats-grid">
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Monthly Revenue</span>
            <div class="stat-card-icon stat-card-icon-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="stat-card-value">₦{{ number_format($totalRevenue) }}</div>
        <div class="stat-card-change">This month's revenue</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Total Orders</span>
            <div class="stat-card-icon stat-card-icon-accent">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalOrders) }}</div>
        <div class="stat-card-change">
            <span style="color:var(--color-warning)">{{ $pendingOrders }}</span> pending
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Customers</span>
            <div class="stat-card-icon stat-card-icon-navy">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalCustomers) }}</div>
        <div class="stat-card-change">Registered customers</div>
    </div>
    <div class="stat-card">
        <div class="stat-card-header">
            <span class="stat-card-label">Products</span>
            <div class="stat-card-icon stat-card-icon-warning">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
        </div>
        <div class="stat-card-value">{{ number_format($totalProducts) }}</div>
        <div class="stat-card-change">
            @if($lowStockProducts > 0)
                <span style="color:var(--color-danger)">{{ $lowStockProducts }} low stock</span>
            @else
                All well stocked
            @endif
        </div>
    </div>
</div>

<div class="admin-grid-2">
    {{-- Recent Orders --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Recent Orders</span>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="table-wrap" style="border:none;border-radius:0">
            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentOrders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order->order_number) }}" class="font-medium text-navy">{{ $order->order_number }}</a><br>
                            <span class="text-xs text-muted">{{ $order->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="text-sm">{{ $order->user->name }}</td>
                        <td class="font-medium">₦{{ number_format($order->total) }}</td>
                        <td><span class="badge status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Top Products --}}
    <div class="admin-card">
        <div class="admin-card-header">
            <span class="admin-card-title">Top Selling Products</span>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>
        <div class="admin-card-body">
            @foreach($topProducts as $product)
            <div class="flex items-center gap-4 mb-4 pb-4" style="border-bottom:1px solid var(--color-border)">
                <img src="{{ $product->main_image ? asset('storage/'.$product->main_image) : asset('assets/images/placeholder.jpg') }}"
                     alt="{{ $product->name }}" style="width:44px;height:44px;border-radius:var(--radius-md);object-fit:cover;border:1px solid var(--color-border)">
                <div class="flex-1">
                    <div class="text-sm font-medium text-navy">{{ Str::limit($product->name, 40) }}</div>
                    <div class="text-xs text-muted">{{ $product->order_items_count }} sales</div>
                </div>
                <div class="font-semi text-sm">₦{{ number_format($product->price) }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
