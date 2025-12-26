@extends('layouts.app')

@section('title', 'Sale Item Details')

@section('content')
    <div class="container">
        <h1 class="mb-4">Sale Item Details</h1>

        <div class="mb-3">
            <a href="{{ route('sales.items.index', $sale->id) }}" class="btn btn-secondary">Back</a>
            <a href="{{ route('sales.items.edit', [$sale->id, $item->id]) }}" class="btn btn-primary">Edit</a>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Product</th>
                            <td>{{ $item->product->name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Quantity</th>
                            <td>{{ $item->quantity }}</td>
                        </tr>
                        <tr>
                            <th>Price</th>
                            <td>{{ number_format($item->price, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Discount</th>
                            <td>{{ number_format($item->discount, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <td>{{ number_format($item->total, 2) }}</td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $item->created_at->format('d-M-Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $item->updated_at->format('d-M-Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
