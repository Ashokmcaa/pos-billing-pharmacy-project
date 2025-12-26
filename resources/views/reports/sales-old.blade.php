@extends('layouts.app')

@section('title', 'Sales Report')

@section('content')
    <div class="container">
        <h1 class="mb-4">Sales Report</h1>

        <!-- Filter Form -->
        <form action="{{ route('reports.sales') }}" method="GET" class="mb-3 row g-2">
            <div class="col-md-3">
                <input type="text" name="q" class="form-control" placeholder="Invoice No" value="{{ request('q') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('reports.sales') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <!-- Sales Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Invoice No</th>
                        <th>Customer</th>
                        <th>Sale Date</th>
                        <th>Subtotal</th>
                        <th>Discount</th>
                        <th>Tax</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $index => $sale)
                        <tr>
                            <td>{{ $sales->firstItem() + $index }}</td>
                            <td>{{ $sale->invoice_no }}</td>
                            <td>{{ $sale->customer?->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($sale->sale_date)->format('d-M-Y') }}</td>
                            <td>{{ number_format($sale->subtotal, 2) }}</td>
                            <td>{{ number_format($sale->discount, 2) }}</td>
                            <td>{{ number_format($sale->tax, 2) }}</td>
                            <td>{{ number_format($sale->total_amount, 2) }}</td>
                            <td>
                                @if ($sale->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($sale->status == 'canceled')
                                    <span class="badge bg-danger">Canceled</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($sale->status) }}</span>
                                @endif
                            </td>
