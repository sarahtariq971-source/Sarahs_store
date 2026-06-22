@extends('layouts.admin')

@section('title', 'Edit Product - Admin Panel')
@section('page-title', 'Edit Product')

@section('admin-content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-semibold">Product Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $product->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label fw-semibold">Category</label>
                    <select name="category_id" id="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label fw-semibold">Original Price</label>
                    <input type="number" step="0.01" name="price" id="price" 
                           class="form-control @error('price') is-invalid @enderror" 
                           value="{{ old('price', $product->price) }}" required>
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="stock" class="form-label fw-semibold">Stock</label>
                    <input type="number" name="stock" id="stock" 
                           class="form-control @error('stock') is-invalid @enderror" 
                           value="{{ old('stock', $product->stock) }}" required>
                    @error('stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- 🔥 SALE PRICE SECTION --}}
            <div class="row p-3 mb-3" style="background: #fef3c7; border-radius: 10px; border: 1px solid #f59e0b;">
                <div class="col-md-12">
                    <h6 class="fw-bold text-warning"><i class="fas fa-tag me-2"></i>Sale / Discount</h6>
                    @if($product->is_discounted)
                        <span class="badge bg-danger">Currently on Sale! {{ $product->discount_percentage }}% OFF</span>
                    @endif
                </div>
                <div class="col-md-6 mb-3">
                    <label for="is_on_sale" class="form-label fw-semibold">Put on Sale?</label>
                    <div class="form-check">
                        <input type="checkbox" name="is_on_sale" id="is_on_sale" class="form-check-input" value="1" 
                               {{ old('is_on_sale', $product->is_on_sale) ? 'checked' : '' }} onchange="toggleSalePrice()">
                        <label class="form-check-label" for="is_on_sale">Enable Sale Price</label>
                    </div>
                </div>
                <div class="col-md-6 mb-3" id="salePriceSection" style="{{ old('is_on_sale', $product->is_on_sale) ? '' : 'display: none;' }}">
                    <label for="sale_price" class="form-label fw-semibold">Sale Price</label>
                    <input type="number" step="0.01" name="sale_price" id="sale_price" 
                           class="form-control @error('sale_price') is-invalid @enderror" 
                           value="{{ old('sale_price', $product->sale_price) }}" placeholder="Must be less than original price">
                    <small class="text-muted">Sale price should be lower than original price</small>
                    @error('sale_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea name="description" id="description" rows="4" 
                          class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label fw-semibold">Product Image</label>
                @if($product->image)
                    <div class="mb-2">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="height: 100px; width: 100px; object-fit: cover; border-radius: 8px;">
                    </div>
                @endif
                <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-muted">Leave empty to keep current image. Max 2MB.</small>
            </div>
            
            <div class="mb-3">
                <div class="form-check">
                    <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" 
                           {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="form-check-label">Active</label>
                </div>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary-custom">
                    <i class="fas fa-save me-2"></i>Update Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('admin-scripts')
<script>
    function toggleSalePrice() {
        const checkbox = document.getElementById('is_on_sale');
        const section = document.getElementById('salePriceSection');
        if (checkbox.checked) {
            section.style.display = 'block';
        } else {
            section.style.display = 'none';
            document.getElementById('sale_price').value = '';
        }
    }
</script>
@endpush
@endsection