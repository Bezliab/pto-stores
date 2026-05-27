@extends('layouts.app')
@section('title', 'My Wishlist')

@section('content')
<div class="section-sm">
<div class="container">
    <div class="dashboard-layout">
        <aside>@include('customer._sidebar')</aside>
        <div>
            <h2 class="text-2xl font-bold text-navy mb-6">My Wishlist</h2>
            @if($wishlist->count())
            <div class="product-grid">
                @foreach($wishlist as $item)
                    @if($item->product)
                        @include('components.product-card', ['product' => $item->product])
                    @endif
                @endforeach
            </div>
            {{ $wishlist->links() }}
            @else
            <div class="empty-state">
                <div class="empty-state-icon">♡</div>
                <div class="empty-state-title">Your wishlist is empty</div>
                <div class="empty-state-text">Save items you love to your wishlist.</div>
                <a href="{{ route('products.index') }}" class="btn btn-primary">Browse Products</a>
            </div>
            @endif
        </div>
    </div>
</div>
</div>
@endsection
