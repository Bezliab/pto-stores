@extends('layouts.admin')
@section('page_title', 'Customers')

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-3">
            <input type="text" name="search" class="form-input" style="max-width:280px" placeholder="Search by name or email..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline btn-sm">Search</button>
            @if(request('search'))<a href="{{ route('admin.customers.index') }}" class="btn btn-ghost btn-sm">Clear</a>@endif
        </form>
    </div>
    <div class="table-wrap" style="border:none;border-radius:0">
        <table class="table">
            <thead><tr><th>Customer</th><th>Phone</th><th>Orders</th><th>Joined</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse($customers as $customer)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <div style="width:36px;height:36px;border-radius:50%;background:var(--color-navy);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:var(--text-sm);flex-shrink:0">
                                {{ strtoupper(substr($customer->name,0,1)) }}
                            </div>
                            <div>
                                <div class="font-medium text-navy">{{ $customer->name }}</div>
                                <div class="text-xs text-muted">{{ $customer->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-sm">{{ $customer->phone ?? '—' }}</td>
                    <td class="text-sm">{{ $customer->orders_count ?? $customer->orders()->count() }}</td>
                    <td class="text-xs text-muted">{{ $customer->created_at->format('M d, Y') }}</td>
                    <td><span class="badge badge-{{ $customer->is_active ? 'success' : 'danger' }}">{{ $customer->is_active ? 'Active' : 'Suspended' }}</span></td>
                    <td><a href="{{ route('admin.customers.show', $customer->id) }}" class="btn btn-outline btn-sm">View</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary" style="padding:var(--sp-8)">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:var(--sp-4) var(--sp-6);border-top:1px solid var(--color-border)">{{ $customers->links() }}</div>
</div>
@endsection
