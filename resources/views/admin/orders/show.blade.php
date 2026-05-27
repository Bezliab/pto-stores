@extends('layouts.admin')
@section('page_title', 'Order '.$order->order_number)
@section('topbar_actions')
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">← Back</a>
@endsection

@section('content')
<div class="admin-grid-2">
    {{-- Left: items + timeline --}}
    <div>
        <div class="admin-card mb-6">
            <div class="admin-card-header">
                <span class="admin-card-title">Items</span>
                <span class="badge status-{{ $order->status }}">{{ $order->status_label }}</span>
            </div>
            <div class="admin-card-body">
                @foreach($order->items as $item)
                <div class="flex items-center gap-4 mb-4 pb-4" style="border-bottom:1px solid var(--color-border)">
                    <img src="{{ $item->product_image ? asset('storage/'.$item->product_image) : asset('assets/images/placeholder.jpg') }}"
                         style="width:56px;height:56px;border-radius:var(--radius-md);object-fit:cover;border:1px solid var(--color-border)">
                    <div class="flex-1">
                        <div class="font-medium text-navy">{{ $item->product_name }}</div>
                        <div class="text-sm text-secondary">{{ $item->quantity }} × ₦{{ number_format($item->price) }}</div>
                    </div>
                    <div class="font-semi">₦{{ number_format($item->total) }}</div>
                </div>
                @endforeach
                <div class="flex justify-between text-sm text-secondary py-2"><span>Subtotal</span><span>₦{{ number_format($order->subtotal) }}</span></div>
                @if($order->discount > 0)<div class="flex justify-between text-sm py-2" style="color:var(--color-success)"><span>Discount</span><span>-₦{{ number_format($order->discount) }}</span></div>@endif
                <div class="flex justify-between text-sm text-secondary py-2"><span>Shipping</span><span>{{ $order->shipping > 0 ? '₦'.number_format($order->shipping) : 'Free' }}</span></div>
                <div class="flex justify-between font-bold text-navy pt-3" style="font-size:var(--text-lg);border-top:2px solid var(--color-border);margin-top:var(--sp-2)">
                    <span>Total</span><span>₦{{ number_format($order->total) }}</span>
                </div>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="admin-card">
            <div class="admin-card-header"><span class="admin-card-title">Update Order Status</span></div>
            <div class="admin-card-body">
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex gap-3">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach(\App\Models\Order::STATUSES as $val => $label)
                            <option value="{{ $val }}" {{ $order->status === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Right: customer + shipping + payment --}}
    <div>
        <div class="admin-card mb-4">
            <div class="admin-card-header"><span class="admin-card-title">Customer</span></div>
            <div class="admin-card-body">
                <div class="font-semi text-navy">{{ $order->user->name }}</div>
                <div class="text-sm text-secondary">{{ $order->user->email }}</div>
                @if($order->user->phone)<div class="text-sm text-secondary">{{ $order->user->phone }}</div>@endif
                <a href="{{ route('admin.customers.show', $order->user->id) }}" class="btn btn-outline btn-sm mt-3">View Customer</a>
            </div>
        </div>
        <div class="admin-card mb-4">
            <div class="admin-card-header"><span class="admin-card-title">Shipping Address</span></div>
            <div class="admin-card-body text-sm text-secondary" style="line-height:1.8">
                @php $addr = $order->shipping_address; @endphp
                <strong class="text-navy">{{ $addr['first_name'] }} {{ $addr['last_name'] }}</strong><br>
                {{ $addr['address_line1'] }}<br>
                @if(!empty($addr['address_line2'])){{ $addr['address_line2'] }}<br>@endif
                {{ $addr['city'] }}, {{ $addr['state'] }}<br>
                @if(!empty($addr['phone']))<strong>Tel:</strong> {{ $addr['phone'] }}@endif
            </div>
        </div>
        <div class="admin-card">
            <div class="admin-card-header"><span class="admin-card-title">Payment Details</span></div>
            <div class="admin-card-body">
                @if($order->payment)
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Gateway</span><span class="font-medium">{{ ucfirst($order->payment->gateway) }}</span></div>
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Reference</span><span class="text-xs font-mono">{{ $order->payment->reference }}</span></div>
                <div class="flex justify-between text-sm mb-3"><span class="text-secondary">Amount</span><span class="font-medium">₦{{ number_format($order->payment->amount) }}</span></div>
                <div class="flex justify-between text-sm"><span class="text-secondary">Status</span>
                    <span class="badge badge-{{ $order->payment->status === 'success' ? 'success' : 'danger' }}">{{ ucfirst($order->payment->status) }}</span>
                </div>
                @if($order->payment->paid_at)
                <div class="flex justify-between text-sm mt-3"><span class="text-secondary">Paid at</span><span>{{ $order->payment->paid_at->format('M d, Y H:i') }}</span></div>
                @endif
                @else
                <p class="text-secondary text-sm">No payment recorded.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
