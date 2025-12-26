@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Edit Product</h5>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Products
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('products.update', $product->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Basic Information -->
                                <div class="col-md-8">
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="card-title mb-0">Basic Information</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="name" class="form-label">Product Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('name') is-invalid @enderror"
                                                            id="name" name="name"
                                                            value="{{ old('name', $product->name) }}" required>
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="sku" class="form-label">SKU</label>
                                                        <input type="text"
                                                            class="form-control @error('sku') is-invalid @enderror"
                                                            id="sku" name="sku"
                                                            value="{{ old('sku', $product->sku) }}">
                                                        @error('sku')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                                    rows="3">{{ old('description', $product->description) }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="category_id" class="form-label">Category</label>
                                                        <select
                                                            class="form-select @error('category_id') is-invalid @enderror"
                                                            id="category_id" name="category_id">
                                                            <option value="">Select Category</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}"
                                                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('category_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="brand_id" class="form-label">Brand</label>
                                                        <select class="form-select @error('brand_id') is-invalid @enderror"
                                                            id="brand_id" name="brand_id">
                                                            <option value="">Select Brand</option>
                                                            @foreach ($brands as $brand)
                                                                <option value="{{ $brand->id }}"
                                                                    {{ old('brand_id', $product->brand_id) == $brand->id ? 'selected' : '' }}>
                                                                    {{ $brand->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('brand_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pricing & Stock -->
                                <div class="col-md-4">
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="card-title mb-0">Pricing & Stock</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label for="price" class="form-label">Price <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" step="0.01"
                                                    class="form-control @error('price') is-invalid @enderror" id="price"
                                                    name="price" value="{{ old('price', $product->price) }}" required>
                                                @error('price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="mb-3">
                                                <label for="cost_price" class="form-label">Cost Price</label>
                                                <input type="number" step="0.01"
                                                    class="form-control @error('cost_price') is-invalid @enderror"
                                                    id="cost_price" name="cost_price"
                                                    value="{{ old('cost_price', $product->cost_price) }}">
                                                @error('cost_price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="current_stock" class="form-label">Current Stock <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number"
                                                            class="form-control @error('current_stock') is-invalid @enderror"
                                                            id="current_stock" name="current_stock"
                                                            value="{{ old('current_stock', $product->current_stock) }}"
                                                            required>
                                                        @error('current_stock')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="min_stock" class="form-label">Min Stock <span
                                                                class="text-danger">*</span></label>
                                                        <input type="number"
                                                            class="form-control @error('min_stock') is-invalid @enderror"
                                                            id="min_stock" name="min_stock"
                                                            value="{{ old('min_stock', $product->min_stock) }}" required>
                                                        @error('min_stock')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Image & Status -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h6 class="card-title mb-0">Image & Status</h6>
                                        </div>
                                        <div class="card-body">
                                            <!-- Current Image -->
                                            @if ($product->image)
                                                <div class="mb-3">
                                                    <label class="form-label">Current Image</label>
                                                    <div>
                                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                            alt="{{ $product->name }}" class="img-thumbnail"
                                                            style="max-height: 200px;">
                                                    </div>
                                                </div>
                                            @endif

                                            <div class="mb-3">
                                                <label for="image" class="form-label">Product Image</label>
                                                <input type="file"
                                                    class="form-control @error('image') is-invalid @enderror"
                                                    id="image" name="image" accept="image/*">
                                                @error('image')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Max file size: 2MB. Supported formats: JPEG, PNG,
                                                    JPG, GIF.</div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="is_active"
                                                        name="is_active"
                                                        {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="is_active">Active Product</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-grid gap-2">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save"></i> Update Product
                                                </button>
                                                <a href="{{ route('products.index') }}"
                                                    class="btn btn-outline-secondary">
                                                    <i class="fas fa-times"></i> Cancel
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Image preview
        document.getElementById('image').addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            const file = e.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (!preview) {
                        const previewDiv = document.createElement('div');
                        previewDiv.className = 'mb-3';
                        previewDiv.innerHTML = `
                        <label class="form-label">New Image Preview</label>
                        <div>
                            <img src="${e.target.result}" class="img-thumbnail" style="max-height: 200px;" id="imagePreview">
                        </div>
                    `;
                        document.getElementById('image').parentNode.after(previewDiv);
                    } else {
                        preview.src = e.target.result;
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
