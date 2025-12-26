@extends('layouts.app')

@section('content')
<div class="container">
    <h3>📦 Current Stock List</h3>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Product Name</th>
                <th>Closing Stock</th>
            </tr>
        </thead>
        <tbody>
            @foreach($stocks as $stock)
            <tr>
                <td>{{ $stock->product_id }}</td>
                <td>{{ $stock->name }}</td>
                <td>{{ $stock->closing }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection