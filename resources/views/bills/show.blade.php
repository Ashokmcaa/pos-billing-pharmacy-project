@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>Bill #{{ $bill->bill_no }}</h2>
        <p>Date: {{ $bill->bill_date }}</p>
        <table class="table table-bordered">
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Tax</th>
                <th>Total</th>
            </tr>
            @foreach ($bill->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($item->tax, 2) }}</td>
                    <td>{{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </table>
        <p>Subtotal: {{ number_format($bill->subtotal, 2) }}</p>
        <p>Discount: {{ number_format($bill->discount, 2) }}</p>
        <p>Tax: {{ number_format($bill->tax, 2) }}</p>
        <h4>Total: {{ number_format($bill->total, 2) }}</h4>
    </div>
@endsection
