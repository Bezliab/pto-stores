@extends('layouts.app')
@section('title', 'Saved Addresses')

@section('content')
<div class="section-sm">
<div class="container">
    <div class="dashboard-layout">
        <aside>@include('customer._sidebar')</aside>
        <div>
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-navy">Saved Addresses</h2>
            </div>

            {{-- Add new address form --}}
            <div class="admin-card mb-6">
                <div class="admin-card-header"><span class="admin-card-title">Add New Address</span></div>
                <div class="admin-card-body">
                    <form method="POST" action="{{ route('customer.addresses.store') }}">
                        @csrf
                        <div class="form-row">
                            <div class="form-group"><label class="form-label">Label</label>
                                <input type="text" name="label" class="form-input" value="{{ old('label', 'Home') }}" placeholder="Home, Work...">
                            </div>
                            <div class="form-group"><label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-input" value="{{ old('phone') }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label class="form-label">First Name *</label>
                                <input type="text" name="first_name" class="form-input" value="{{ old('first_name') }}" required>
                            </div>
                            <div class="form-group"><label class="form-label">Last Name *</label>
                                <input type="text" name="last_name" class="form-input" value="{{ old('last_name') }}" required>
                            </div>
                        </div>
                        <div class="form-group"><label class="form-label">Address *</label>
                            <input type="text" name="address_line1" class="form-input" value="{{ old('address_line1') }}" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label class="form-label">City *</label>
                                <input type="text" name="city" class="form-input" value="{{ old('city') }}" required>
                            </div>
                            <div class="form-group"><label class="form-label">State *</label>
                                <input type="text" name="state" class="form-input" value="{{ old('state') }}" required>
                            </div>
                        </div>
                        <label class="filter-item mb-4" style="gap:var(--sp-2)">
                            <input type="checkbox" name="is_default" value="1" style="accent-color:var(--color-navy)">
                            <span class="text-sm">Set as default address</span>
                        </label>
                        <button type="submit" class="btn btn-primary">Save Address</button>
                    </form>
                </div>
            </div>

            {{-- Existing addresses --}}
            @forelse($addresses as $address)
            <div class="admin-card mb-4">
                <div class="admin-card-body">
                    <div class="flex items-start justify-between">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="font-semi text-navy">{{ $address->label }}</span>
                                @if($address->is_default)
                                    <span class="badge badge-navy">Default</span>
                                @endif
                            </div>
                            <div class="text-sm text-secondary" style="line-height:1.8">
                                {{ $address->full_name }}<br>
                                {{ $address->address_line1 }}<br>
                                {{ $address->city }}, {{ $address->state }}<br>
                                @if($address->phone)Tel: {{ $address->phone }}@endif
                            </div>
                        </div>
                        <div class="flex gap-2">
                            @if(!$address->is_default)
                            <form method="POST" action="{{ route('customer.addresses.default', $address) }}">
                                @csrf
                                <button type="submit" class="btn btn-outline btn-sm">Set Default</button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('customer.addresses.destroy', $address) }}"
                                  onsubmit="return confirm('Delete this address?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="color:var(--color-danger);border:1.5px solid var(--color-danger)">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <div class="empty-state-icon">📍</div>
                <div class="empty-state-title">No addresses saved</div>
                <div class="empty-state-text">Add a delivery address above.</div>
            </div>
            @endforelse
        </div>
    </div>
</div>
</div>
@endsection
