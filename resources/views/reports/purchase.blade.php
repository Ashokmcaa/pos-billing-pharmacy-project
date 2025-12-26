@extends('layouts.app')

@section('title', 'Purchase Report')

@section('content')
    <div class="container">
        <h1 class="mb-4">Purchase Report</h1>

        <!-- Filter Form -->
        <form action="{{ route('reports.purchase') }}" method="GET" class="mb-3 row g-2">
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
                <a href="{{ route('reports.purchase') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <!-- Purchases Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Invoice No</th>
                        <th>Supplier</th>
                        <th>Purchase Date</th>
                        <th>Total Amount</th>
                        <th>Total Discount</th>
                        <th>Total Tax</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $index => $purchase)
                        <tr>
                            <td>{{ $purchases->firstItem() + $index }}</td>
                            <td>{{ $purchase->invoice_no }}</td>
                            <td>{{ $purchase->supplier?->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d-M-Y') }}</td>
                            <td>{{ number_format($purchase->total_amount, 2) }}</td>
                            <td>{{ number_format($purchase->total_discount, 2) }}</td>
                            <td>{{ number_format($purchase->total_tax, 2) }}</td>
                            <td>
                                @if ($purchase->status == 'received')
                                    <span class="badge bg-success">Received</span>
                                @elseif($purchase->status == 'canceled')
                                    <span class="badge bg-danger">Canceled</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($purchase->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No purchases found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $purchases->withQueryString()->links() }}
        </div>
    </div>
@endsection
