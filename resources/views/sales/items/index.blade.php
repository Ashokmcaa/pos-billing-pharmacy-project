@extends('layouts.app')

@section('title', 'Sale Items')

@section('content')
    <div class="container">
        <h1 class="mb-4">Sale Items for Invoice #{{ $sale->invoice_no ?? $sale->id }}</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="mb-3">
            <a href="{{ route('sales.items.create', $sale->id) }}" class="btn btn-success">Add Sale Item</a>
            <a href="{{ route('sales.index') }}" class="btn btn-secondary">Back to Sales</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Discount</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->product->name ?? '-' }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ number_format($item->price, 2) }}</td>
                            <td>{{ number_format($item->discount, 2) }}</td>
                            <td>{{ number_format($item->total, 2) }}</td>
                            <td>
                                <a href="{{ route('sales.items.show', [$sale->id, $item->id]) }}"
                                    class="btn btn-sm btn-info">Show</a>
                                <a href="{{ route('sales.items.edit', [$sale->id, $item->id]) }}"
                                    class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('sales.items.destroy', [$sale->id, $item->id]) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No sale items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
