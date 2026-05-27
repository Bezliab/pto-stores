@extends('layouts.admin')
@section('page_title', 'Edit Product')
@section('topbar_actions')
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline btn-sm">← Back</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="admin-grid-2">
        <div>
            <div class="admin-card mb-6">
                <div class="admin-card-header"><span class="admin-card-title">Product Information</span></div>
                <div class="admin-card-body">
                    <div class="form-group">
                        <label class="form-label">Product Name *</label>
                        <input type="text" name="name" class="form-input" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Short Description</label>
                        <textarea name="short_description" class="form-textarea" rows="2">{{ old('short_description', $product->short_description) }}</textarea>
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Full Description *</label>
                        <textarea name="description" class="form-textarea" rows="6" required>{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>
            <div class="admin-card">
                <div class="admin-card-header"><span class="admin-card-title">Images</span></div>
                <div class="admin-card-body">
                    @if($product->images)
                    <div class="flex gap-3 flex-wrap mb-4">
                        @foreach($product->images as $img)
                        <img src="{{ asset('storage/'.$img) }}" style="width:80px;height:80px;object-fit:cover;border-radius:var(--radius-md);border:1px solid var(--color-border)">
                        @endforeach
                    </div>
                    @endif
                    <div class="image-upload-area" onclick="document.getElementById('images').click()">
                        <div class="image-upload-icon">📷</div>
                        <div class="image-upload-text"><strong>Upload new images</strong> to replace existing</div>
                    </div>
                    <input type="file" id="images" name="images[]" multiple accept="image/*" style="display:none" onchange="previewImages(this)">
                    <div id="imagePreview" class="flex gap-3 flex-wrap mt-3"></div>
                </div>
            </div>
        </div>
        <div>
            <div class="admin-card mb-6">
                <div class="admin-card-header"><span class="admin-card-title">Pricing & Stock</span></div>
                <div class="admin-card-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Price (₦) *</label>
                            <input type="number" name="price" class="form-input" step="0.01" value="{{ old('price', $product->price) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Compare Price (₦)</label>
                            <input type="number" name="compare_price" class="form-input" step="0.01" value="{{ old('compare_price', $product->compare_price) }}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Stock Qty *</label>
                            <input type="number" name="stock" class="form-input" value="{{ old('stock', $product->stock) }}" min="0" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" class="form-input" value="{{ old('sku', $product->sku) }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="admin-card mb-6">
                <div class="admin-card-header"><span class="admin-card-title">Organisation</span></div>
                <div class="admin-card-body">
                    <div class="form-group mb-0">
                        <label class="form-label">Category *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="admin-card mb-6">
                <div class="admin-card-header"><span class="admin-card-title">Visibility</span></div>
                <div class="admin-card-body">
                    <label class="filter-item mb-4" style="gap:var(--sp-3)">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} style="accent-color:var(--color-navy);width:16px;height:16px">
                        <div><div class="font-medium text-sm">Active</div><div class="text-xs text-muted">Visible in store</div></div>
                    </label>
                    <label class="filter-item" style="gap:var(--sp-3)">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} style="accent-color:var(--color-navy);width:16px;height:16px">
                        <div><div class="font-medium text-sm">Featured</div><div class="text-xs text-muted">Show on homepage</div></div>
                    </label>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-full btn-lg">Update Product</button>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
function previewImages(input) {
    const preview = document.getElementById('imagePreview');
    preview.innerHTML = '';
    [...input.files].forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:80px;height:80px;object-fit:cover;border-radius:var(--radius-md);border:1px solid var(--color-border)';
            preview.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endpush
