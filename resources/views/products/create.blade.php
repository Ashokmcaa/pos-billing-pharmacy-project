@extends('layouts.app')

@section('title', 'Add New Product')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h1 class="h3 card-title mb-0">Add New Product</h1>
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Products
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
                            autocomplete="on">
                            @csrf

                            <div class="row">
                                <!-- Basic Information -->
                                <div class="col-md-8">
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h2 class="h5 card-title mb-0">Basic Information</h2>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="name" class="form-label">Product Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text"
                                                            class="form-control @error('name') is-invalid @enderror"
                                                            id="name" name="name" value="{{ old('name') }}"
                                                            required autocomplete="product-name"
                                                            aria-describedby="nameHelp">
                                                        @error('name')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div id="nameHelp" class="form-text">Enter the product name as it
                                                            should appear.</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="barcode" class="form-label">Barcode</label>
                                                        <input type="text"
                                                            class="form-control @error('barcode') is-invalid @enderror"
                                                            id="barcode" name="barcode" value="{{ old('barcode') }}"
                                                            autocomplete="off" aria-describedby="barcodeHelp">
                                                        @error('barcode')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div id="barcodeHelp" class="form-text">Leave empty to auto-generate
                                                            barcode.</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                                    rows="3" autocomplete="product-description" aria-describedby="descriptionHelp">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="descriptionHelp" class="form-text">Optional product description.
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="category_id" class="form-label">Category <span
                                                                class="text-danger">*</span></label>
                                                        <select
                                                            class="form-select @error('category_id') is-invalid @enderror"
                                                            id="category_id" name="category_id" required
                                                            aria-describedby="categoryHelp">
                                                            <option value="">Select Category</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}"
                                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('category_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div id="categoryHelp" class="form-text">Select the product
                                                            category.</div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="brand_id" class="form-label">Brand</label>
                                                        <select class="form-select @error('brand_id') is-invalid @enderror"
                                                            id="brand_id" name="brand_id" aria-describedby="brandHelp">
                                                            <option value="">Select Brand</option>
                                                            @foreach ($brands as $brand)
                                                                <option value="{{ $brand->id }}"
                                                                    {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                                                                    {{ $brand->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @error('brand_id')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                        <div id="brandHelp" class="form-text">Select the product brand
                                                            (optional).</div>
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
                                            <h2 class="h5 card-title mb-0">Pricing & Stock</h2>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label for="unit" class="form-label">Unit <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-select @error('unit') is-invalid @enderror"
                                                    id="unit" name="unit" required aria-describedby="unitHelp">
                                                    <option value="">Select Unit</option>
                                                    <option value="strip" {{ old('unit') == 'strip' ? 'selected' : '' }}>
                                                        Strip</option>
                                                    <option value="bottle"
                                                        {{ old('unit') == 'bottle' ? 'selected' : '' }}>Bottle</option>
                                                    <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>
                                                        Box</option>
                                                    <option value="tablet"
                                                        {{ old('unit') == 'tablet' ? 'selected' : '' }}>Tablet</option>
                                                    <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>ML
                                                    </option>
                                                    <option value="piece" {{ old('unit') == 'piece' ? 'selected' : '' }}>
                                                        Piece</option>
                                                </select>
                                                @error('unit')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="unitHelp" class="form-text">Select the product unit type.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="mrp" class="form-label">MRP (Maximum Retail Price) <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" step="0.01"
                                                    class="form-control @error('mrp') is-invalid @enderror" id="mrp"
                                                    name="mrp" value="{{ old('mrp') }}" required min="0"
                                                    autocomplete="off" aria-describedby="mrpHelp">
                                                @error('mrp')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="mrpHelp" class="form-text">Maximum Retail Price in ₹.</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="cost_price" class="form-label">Cost Price</label>
                                                <input type="number" step="0.01"
                                                    class="form-control @error('cost_price') is-invalid @enderror"
                                                    id="cost_price" name="cost_price" value="{{ old('cost_price') }}"
                                                    min="0" autocomplete="off" aria-describedby="costPriceHelp">
                                                @error('cost_price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="costPriceHelp" class="form-text">Product cost price in ₹
                                                    (optional).</div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="selling_price" class="form-label">Selling Price <span
                                                        class="text-danger">*</span></label>
                                                <input type="number" step="0.01"
                                                    class="form-control @error('selling_price') is-invalid @enderror"
                                                    id="selling_price" name="selling_price"
                                                    value="{{ old('selling_price') }}" required min="0"
                                                    autocomplete="off" aria-describedby="sellingPriceHelp">
                                                @error('selling_price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="sellingPriceHelp" class="form-text">Actual selling price in ₹.
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                                                <input type="number" step="0.01"
                                                    class="form-control @error('tax_rate') is-invalid @enderror"
                                                    id="tax_rate" name="tax_rate" value="{{ old('tax_rate', 0) }}"
                                                    min="0" max="100" autocomplete="off"
                                                    aria-describedby="taxRateHelp">
                                                @error('tax_rate')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="taxRateHelp" class="form-text">GST tax rate percentage (0-100).
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label for="min_stock" class="form-label">Minimum Stock <span
                                                        class="text-danger">*</span></label>
                                                <input type="number"
                                                    class="form-control @error('min_stock') is-invalid @enderror"
                                                    id="min_stock" name="min_stock" value="{{ old('min_stock', 0) }}"
                                                    required min="0" autocomplete="off"
                                                    aria-describedby="minStockHelp">
                                                @error('min_stock')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="minStockHelp" class="form-text">Low stock alert threshold.</div>
                                            </div>
                                            {{-- stock --}}
                                            <div class="mb-3">
                                                <label for="stock" class="form-label">Stock <span
                                                        class="text-danger">*</span></label>
                                                <input type="number"
                                                    class="form-control @error('stock') is-invalid @enderror"
                                                    id="stock" name="stock" value="{{ old('stock', 0) }}" required
                                                    min="0" autocomplete="off" aria-describedby="StockHelp">
                                                @error('stock')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div id="Stock" class="form-text">Low stock alert.</div>

                                            {{-- stock end --}}


                                        </div>
                                    </div>

                                    <!-- Image & Status -->
                                    <div class="card mb-4">
                                        <div class="card-header">
                                            <h2 class="h5 card-title mb-0">Image & Status</h2>
                                        </div>
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <label for="image" class="form-label">Product Image</label>
                                                <input type="file"
                                                    class="form-control @error('image') is-invalid @enderror"
                                                    id="image" name="image" accept="image/*"
                                                    aria-describedby="imageHelp">
                                                @error('image')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div id="imageHelp" class="form-text">Max file size: 2MB. Supported
                                                    formats: JPEG, PNG, JPG, GIF, WEBP.</div>
                                            </div>

                                            <!-- Image Preview -->
                                            <div id="imagePreviewContainer" class="mb-3 d-none">
                                                <label class="form-label">Image Preview</label>
                                                <div>
                                                    <img id="imagePreview" class="img-thumbnail"
                                                        style="max-height: 200px;" alt="Product image preview">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="status"
                                                        name="status" value="1"
                                                        {{ old('status', true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="status">Product Status
                                                        (Active)</label>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" id="is_active"
                                                        name="is_active" value="1"
                                                        {{ old('is_active', true) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="is_active">Product Active</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-grid gap-2">
                                                <button type="submit" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-save"></i> Create Product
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
            const file = e.target.files[0];
            const previewContainer = document.getElementById('imagePreviewContainer');
            const preview = document.getElementById('imagePreview');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.classList.remove('d-none');
                }
                reader.readAsDataURL(file);
            } else {
                previewContainer.classList.add('d-none');
            }
        });

        // Auto-calculate selling price if not set
        document.getElementById('mrp').addEventListener('change', function() {
            const sellingPrice = document.getElementById('selling_price');
            if (!sellingPrice.value) {
                sellingPrice.value = this.value;
            }
        });
    </script>
@endpush
