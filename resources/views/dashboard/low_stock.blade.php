@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Low Stock Products</h2>

        @if ($lowStockProducts->isEmpty())
            <div class="alert alert-success">All products have sufficient stock.</div>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Available Stock</th>
                        <th>Minimum Stock</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($lowStockProducts as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->available_stock }}</td>
                            <td>{{ $product->min_stock ?? 0 }}</td>
                            <td>
                                @if ($product->available_stock <= ($product->min_stock ?? 0))
                                    <span class="badge bg-danger">Low Stock</span>
                                @else
                                    <span class="badge bg-success">OK</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
