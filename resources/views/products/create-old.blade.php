@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Create Product</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label>Barcode</label>
                <input type="text" name="barcode" class="form-control" value="{{ old('barcode') }}">
            </div>

            <div class="mb-3">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Brand</label>
                <select name="brand_id" class="form-control">
                    <option value="">Select Brand</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Unit</label>
                <input type="text" name="unit" class="form-control" value="{{ old('unit') }}"
                    placeholder="Strip / Bottle / Box / Tablet / ml" required>
            </div>

            <div class="mb-3">
                <label>MRP</label>
                <input type="number" step="0.01" name="mrp" class="form-control" value="{{ old('mrp') }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Cost Price</label>
                <input type="number" step="0.01" name="cost_price" class="form-control" value="{{ old('cost_price') }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Selling Price</label>
                <input type="number" step="0.01" name="selling_price" class="form-control"
                    value="{{ old('selling_price') }}" required>
            </div>

            <div class="mb-3">
                <label>Tax Rate (%)</label>
                <input type="number" step="0.01" name="tax_rate" class="form-control" value="{{ old('tax_rate') }}"
                    required>
            </div>
            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required>
            </div>

            <div class="mb-3">
                <label>Minimum Stock</label>
                <input type="number" name="min_stock" class="form-control" value="{{ old('min_stock') }}" required>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Create Product</button>
        </form>
    </div>
@endsection
