@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Batch</h2>
        <a href="{{ route('batches.index') }}" class="btn btn-secondary mb-3">Back</a>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('batches.update', $batch->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Product</label>
                <select name="product_id" class="form-control" required>
                    <option value="">-- Select Product --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @if ($batch->product_id == $product->id) selected @endif>
                            {{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Batch No</label>
                <input type="text" name="batch_no" class="form-control" value="{{ $batch->batch_no }}" required>
            </div>

            <div class="mb-3">
                <label>Expiry Date</label>
                <input type="date" name="expiry_date" class="form-control" value="{{ $batch->expiry_date }}">
            </div>

            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" value="{{ $batch->stock }}" required>
            </div>

            <div class="mb-3">
                <label>Cost Price</label>
                <input type="number" name="cost_price" class="form-control" step="0.01" value="{{ $batch->cost_price }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Selling Price</label>
                <input type="number" name="selling_price" class="form-control" step="0.01"
                    value="{{ $batch->selling_price }}" required>
            </div>

            <button type="submit" class="btn btn-success">Update Batch</button>
        </form>
    </div>
@endsection
