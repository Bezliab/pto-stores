@extends('layouts.admin')
@section('page_title', 'Orders')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex gap-3 flex-1">
            <input type="text" name="search" class="form-input" style="max-width:260px" placeholder="Search order # or email..." value="{{ request('search') }}">
            <select name="status" class="form-select" style="max-width:160px">
                <option value="">All Statuses</option>
                @foreach(\App\Models\Order::STATUSES as $val => $label)
                    <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
            @if(request()->hasAny(['search','status']))<a href="{{ route('admin.orders.index') }}" class="btn btn-ghost btn-sm">Clear</a>@endif
        </form>
    </div>
    <div class="table-wrap" style="border:none;border-radius:0">
        <table class="table">
            <thead>
                <tr><th>Order</th><th>Customer</th><th>Items</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order->order_number) }}" class="font-medium text-navy">{{ $order->order_number }}</a></td>
                    <td>
                        <div class="text-sm font-medium">{{ $order->user->name }}</div>
                        <div class="text-xs text-muted">{{ $order->user->email }}</div>
                    </td>
                    <td class="text-sm">{{ $order->items->count() }}</td>
                    <td class="font-medium">₦{{ number_format($order->total) }}</td>
                    <td>
                        @if($order->payment)
                            <span class="badge badge-{{ $order->payment->status === 'success' ? 'success' : ($order->payment->status === 'failed' ? 'danger' : 'warning') }}">
                                {{ ucfirst($order->payment->status) }}
                            </span>
                        @else
                            <span class="badge badge-gray">None</span>
                        @endif
                    </td>
                    <td><span class="badge status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                    <td class="text-xs text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('admin.orders.show', $order->order_number) }}" class="btn btn-outline btn-sm">View</a></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-secondary" style="padding:var(--sp-8)">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:var(--sp-4) var(--sp-6);border-top:1px solid var(--color-border)">{{ $orders->links() }}</div>
</div>
@endsection
