@extends('layouts.app')

@section('title', 'Edit Sale Item')

@section('content')
    <div class="container">
        <h1 class="mb-4">Edit Sale Item for Invoice #{{ $sale->invoice_no ?? $sale->id }}</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sales.items.update', [$sale->id, $item->id]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Product <span class="text-danger">*</span></label>
                <select name="product_id" class="form-control" required>
                    <option value="">-- Select Product --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                            {{ old('product_id', $item->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $item->quantity) }}"
                    min="1" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Price <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $item->price) }}"
                    min="0" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount</label>
                <input type="number" name="discount" class="form-control" value="{{ old('discount', $item->discount) }}"
                    min="0" step="0.01">
            </div>

            <button type="submit" class="btn btn-primary">Update Item</button>
            <a href="{{ route('sales.items.index', $sale->id) }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
