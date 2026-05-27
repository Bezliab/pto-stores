@extends('layouts.admin')
@section('page_title', 'Categories')

@section('content')
<div class="admin-grid-2">
    {{-- Add form --}}
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Add Category</span></div>
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-input" accept="image/*">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-input" value="{{ old('sort_order', 0) }}">
                    </div>
                    <div class="form-group" style="display:flex;align-items:flex-end">
                        <label class="filter-item" style="gap:var(--sp-2)">
                            <input type="checkbox" name="is_active" value="1" checked style="accent-color:var(--color-navy)">
                            <span>Active</span>
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-full">Add Category</button>
            </form>
        </div>
    </div>

    {{-- List --}}
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">All Categories ({{ $categories->total() }})</span></div>
        <div class="table-wrap" style="border:none;border-radius:0">
            <table class="table">
                <thead><tr><th>Name</th><th>Products</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td class="font-medium text-navy">{{ $cat->name }}</td>
                        <td>{{ $cat->products_count }}</td>
                        <td><span class="badge badge-{{ $cat->is_active ? 'success' : 'gray' }}">{{ $cat->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <div class="table-actions">
                                <form method="POST" action="{{ route('admin.categories.update', $cat) }}" class="flex gap-1 items-center">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="name" value="{{ $cat->name }}">
                                    <input type="hidden" name="is_active" value="{{ $cat->is_active ? 0 : 1 }}">
                                    <button type="submit" class="table-action-btn" title="{{ $cat->is_active ? 'Deactivate' : 'Activate' }}" style="color:var(--color-{{ $cat->is_active ? 'warning' : 'success' }})">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $cat->is_active ? 'M10 9v6m4-6v6' : 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z' }}M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($cat->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="table-action-btn table-action-delete" title="Delete">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-secondary" style="padding:var(--sp-6)">No categories yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:var(--sp-4) var(--sp-6);border-top:1px solid var(--color-border)">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
