@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Add New Batch</h2>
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

        <form action="{{ route('batches.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Product</label>
                <select name="product_id" class="form-control" required>
                    <option value="">-- Select Product --</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Batch No</label>
                <input type="text" name="batch_no" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Expiry Date</label>
                <input type="date" name="expiry_date" class="form-control">
            </div>

            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" value="0" required>
            </div>

            <div class="mb-3">
                <label>Cost Price</label>
                <input type="number" name="cost_price" class="form-control" step="0.01" required>
            </div>

            <div class="mb-3">
                <label>Selling Price</label>
                <input type="number" name="selling_price" class="form-control" step="0.01" required>
            </div>

            <button type="submit" class="btn btn-success">Save Batch</button>
        </form>
    </div>
@endsection
