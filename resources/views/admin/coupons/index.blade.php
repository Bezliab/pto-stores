@extends('layouts.admin')
@section('page_title', 'Coupons')

@section('content')
<div class="admin-grid-2">
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Create Coupon</span></div>
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.coupons.store') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-input" value="{{ old('code') }}" placeholder="e.g. SAVE20" style="text-transform:uppercase" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Type *</label>
                        <select name="type" class="form-select" required>
                            <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>Fixed (₦)</option>
                            <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Value *</label>
                        <input type="number" name="value" class="form-input" value="{{ old('value') }}" step="0.01" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Min Order (₦)</label>
                        <input type="number" name="min_order" class="form-input" value="{{ old('min_order') }}" step="0.01">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Max Uses</label>
                        <input type="number" name="max_uses" class="form-input" value="{{ old('max_uses') }}" min="1">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Expires At</label>
                    <input type="date" name="expires_at" class="form-input" value="{{ old('expires_at') }}">
                </div>
                <label class="filter-item mb-4" style="gap:var(--sp-2)">
                    <input type="checkbox" name="is_active" value="1" checked style="accent-color:var(--color-navy)">
                    <span>Active</span>
                </label>
                <button type="submit" class="btn btn-primary btn-full">Create Coupon</button>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">All Coupons ({{ $coupons->total() }})</span></div>
        <div class="table-wrap" style="border:none;border-radius:0">
            <table class="table">
                <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Used</th><th>Expires</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($coupons as $coupon)
                    <tr>
                        <td class="font-mono font-semi text-navy">{{ $coupon->code }}</td>
                        <td class="text-sm">{{ ucfirst($coupon->type) }}</td>
                        <td class="font-medium">{{ $coupon->type === 'fixed' ? '₦'.number_format($coupon->value) : $coupon->value.'%' }}</td>
                        <td class="text-sm">{{ $coupon->used_count }}{{ $coupon->max_uses ? '/'.$coupon->max_uses : '' }}</td>
                        <td class="text-xs text-muted">{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}</td>
                        <td>
                            @if(!$coupon->isValid())<span class="badge badge-danger">Invalid</span>
                            @elseif($coupon->is_active)<span class="badge badge-success">Active</span>
                            @else<span class="badge badge-gray">Inactive</span>@endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}"
                                  onsubmit="return confirm('Delete coupon {{ $coupon->code }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="table-action-btn table-action-delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-secondary" style="padding:var(--sp-6)">No coupons yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:var(--sp-4) var(--sp-6);border-top:1px solid var(--color-border)">{{ $coupons->links() }}</div>
    </div>
</div>
@endsection
