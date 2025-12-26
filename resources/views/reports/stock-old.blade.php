@extends('layouts.app')

@section('title', 'Stock Report')

@section('content')
    <div class="container">
        <h1 class="mb-4">Stock Report</h1>

        <!-- Filter Form -->
        <form action="{{ route('reports.stock') }}" method="GET" class="mb-3 row g-2">
            <div class="col-md-3">
                <input type="text" name="q" class="form-control" placeholder="Search Product"
                    value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <label class="form-check-label">
                    <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }}> Low
                    Stock Only
                </label>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('reports.stock') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <!-- Stock Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Available Stock</th>
                        <th>Min Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $index => $product)
                        @php
                            $isLowStock = $product->available_stock <= ($product->min_stock ?? 0);
                        @endphp
                        <tr @if ($isLowStock) class="table-danger" @endif>
                            <td>{{ $products->firstItem() + $index }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category?->name ?? '-' }}</td>
                            <td>{{ $product->available_stock }}</td>
                            <td>{{ $product->min_stock ?? 0 }}</td>
                            <td>
                                @if ($isLowStock)
                                    <span class="badge bg-danger">Low</span>
                                @else
                                    <span class="badge bg-success">OK</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No products found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $products->withQueryString()->links() }}
        </div>
    </div>
@endsection
