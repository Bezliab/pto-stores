@extends('layouts.admin')
@section('page_title', 'Banners')

@section('content')
<div class="admin-grid-2">
    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Add Banner</span></div>
        <div class="admin-card-body">
            <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-input" value="{{ old('title') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Subtitle</label>
                    <input type="text" name="subtitle" class="form-input" value="{{ old('subtitle') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Image *</label>
                    <input type="file" name="image" class="form-input" accept="image/*" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Link URL</label>
                        <input type="url" name="link" class="form-input" value="{{ old('link') }}" placeholder="https://...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Button Text</label>
                        <input type="text" name="button_text" class="form-input" value="{{ old('button_text', 'Shop Now') }}">
                    </div>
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
                <button type="submit" class="btn btn-primary btn-full">Add Banner</button>
            </form>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><span class="admin-card-title">Active Banners</span></div>
        <div class="admin-card-body">
            @forelse($banners as $banner)
            <div class="flex items-start gap-4 mb-4 pb-4" style="border-bottom:1px solid var(--color-border)">
                <img src="{{ asset('storage/'.$banner->image) }}" alt="{{ $banner->title }}"
                     style="width:80px;height:50px;object-fit:cover;border-radius:var(--radius-md);border:1px solid var(--color-border);flex-shrink:0">
                <div class="flex-1">
                    <div class="font-medium text-navy">{{ $banner->title }}</div>
                    @if($banner->subtitle)<div class="text-xs text-muted">{{ Str::limit($banner->subtitle, 50) }}</div>@endif
                    <span class="badge badge-{{ $banner->is_active ? 'success' : 'gray' }} mt-1">{{ $banner->is_active ? 'Active' : 'Inactive' }}</span>
                </div>
                <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}"
                      onsubmit="return confirm('Delete this banner?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="table-action-btn table-action-delete">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </form>
            </div>
            @empty
            <div class="empty-state" style="padding:var(--sp-8) 0">
                <div class="empty-state-title">No banners yet</div>
                <div class="empty-state-text">Add your first hero banner.</div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
