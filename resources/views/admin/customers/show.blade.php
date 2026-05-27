@extends('layouts.admin')
@section('page_title', $customer->name)
@section('topbar_actions')
    <a href="{{ route('admin.customers.index') }}" class="btn btn-outline btn-sm">← Back</a>
@endsection

@section('content')
<div class="admin-grid-2">
    <div>
        <div class="admin-card mb-6">
            <div class="admin-card-header"><span class="admin-card-title">Customer Profile</span></div>
            <div class="admin-card-body">
                <div style="width:64px;height:64px;border-radius:50%;background:var(--color-navy);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;margin-bottom:var(--sp-4)">
                    {{ strtoupper(substr($customer->name,0,1)) }}
                </div>
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Name</span><span class="font-medium">{{ $customer->name }}</span></div>
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Email</span><span>{{ $customer->email }}</span></div>
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Phone</span><span>{{ $customer->phone ?? '—' }}</span></div>
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Joined</span><span>{{ $customer->created_at->format('M d, Y') }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-secondary">Status</span>
                    <span class="badge badge-{{ $customer->is_active ? 'success' : 'danger' }}">{{ $customer->is_active ? 'Active' : 'Suspended' }}</span>
                </div>
            </div>
        </div>
        <div class="admin-card">
            <div class="admin-card-header"><span class="admin-card-title">Order Summary</span></div>
            <div class="admin-card-body">
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Total Orders</span><span class="font-medium">{{ $orders->total() }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-secondary">Total Spent</span>
                    <span class="font-bold text-navy">₦{{ number_format($customer->orders()->where('status','!=','cancelled')->sum('total')) }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Order History</span></div>
        <div class="table-wrap" style="border:none;border-radius:0">
            <table class="table">
                <thead><tr><th>Order</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $order->order_number) }}" class="font-medium text-navy">{{ $order->order_number }}</a></td>
                        <td>₦{{ number_format($order->total) }}</td>
                        <td><span class="badge status-{{ $order->status }}">{{ $order->status_label }}</span></td>
                        <td class="text-xs text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-secondary" style="padding:var(--sp-6)">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:var(--sp-4) var(--sp-6);border-top:1px solid var(--color-border)">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
