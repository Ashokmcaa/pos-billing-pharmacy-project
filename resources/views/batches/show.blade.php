@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Batch Details</h2>
        <a href="{{ route('batches.index') }}" class="btn btn-secondary mb-3">Back</a>

        <div class="card">
            <div class="card-header">
                Batch #{{ $batch->batch_no }}
            </div>
            <div class="card-body">
                <p><strong>Product:</strong> {{ $batch->product->name }}</p>
                <p><strong>Batch No:</strong> {{ $batch->batch_no }}</p>
                <p><strong>Expiry Date:</strong>
                    {{ $batch->expiry_date ? \Carbon\Carbon::parse($batch->expiry_date)->format('d-m-Y') : '-' }}</p>
                <p><strong>Stock:</strong> {{ $batch->stock }}</p>
                <p><strong>Cost Price:</strong> {{ $batch->cost_price }}</p>
                <p><strong>Selling Price:</strong> {{ $batch->selling_price }}</p>
            </div>
        </div>
    </div>
@endsection
