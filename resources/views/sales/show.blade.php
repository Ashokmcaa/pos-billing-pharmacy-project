@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Sale Details - {{ $sale->invoice_no }}</h1>

        <a href="{{ route('sales.index') }}" class="btn btn-secondary mb-3">Back to List</a>
        <a href="{{ route('sales.edit', $sale->id) }}" class="btn btn-warning mb-3">Edit Sale</a>

        <div class="mb-3">
            <strong>Invoice No:</strong> {{ $sale->invoice_no }}<br>
            <strong>Total Amount:</strong> {{ number_format($sale->total_amount, 2) }}<br>
            <strong>Tax:</strong> {{ number_format($sale->tax, 2) }}<br>
            <strong>Discount:</strong> {{ number_format($sale->discount, 2) }}<br>
            <strong>Paid Amount:</strong> {{ number_format($sale->paid_amount, 2) }}<br>
            <strong>Created At:</strong> {{ $sale->created_at->format('Y-m-d H:i') }}
        </div>

        {{-- <h4>Sale Items</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->saleItems as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Deleted Product' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->rate, 2) }}</td>
                        <td>{{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table> --}}
    </div>
@endsection
