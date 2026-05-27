@extends('layouts.admin')
@section('page_title', 'Products')
@section('topbar_actions')
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">+ New Product</a>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-card-header">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex gap-3 flex-1">
            <input type="text" name="search" class="form-input" style="max-width:280px" placeholder="Search products..." value="{{ request('search') }}">
            <select name="category" class="form-select" style="max-width:180px">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline btn-sm">Filter</button>
            @if(request()->hasAny(['search','category']))
                <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">Clear</a>
            @endif
        </form>
    </div>
    <div class="table-wrap" style="border:none;border-radius:0">
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>
                        <div class="table-product-info">
                            <img src="{{ $product->main_image ? asset('storage/'.$product->main_image) : asset('assets/images/placeholder.jpg') }}"
                                 alt="{{ $product->name }}" class="table-product-image">
                            <div>
                                <div class="table-product-name">{{ Str::limit($product->name, 45) }}</div>
                                @if($product->sku)<div class="table-product-sku">SKU: {{ $product->sku }}</div>@endif
                            </div>
                        </div>
                    </td>
                    <td class="text-sm">{{ $product->category->name }}</td>
                    <td class="font-medium">₦{{ number_format($product->price) }}</td>
                    <td>
                        <span class="{{ $product->stock <= 0 ? 'stock-out' : ($product->stock <= 5 ? 'stock-low' : 'stock-in') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-1">
                            @if($product->is_active)<span class="badge badge-success">Active</span>@else<span class="badge badge-gray">Inactive</span>@endif
                            @if($product->is_featured)<span class="badge badge-navy">Featured</span>@endif
                        </div>
                    </td>
                    <td>
                        <div class="table-actions">
                            <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="table-action-btn table-action-view" title="View">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="table-action-btn table-action-edit" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="table-action-btn table-action-delete" title="Delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-secondary" style="padding:var(--sp-8)">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:var(--sp-4) var(--sp-6);border-top:1px solid var(--color-border)">
        {{ $products->links() }}
    </div>
</div>
@endsection
