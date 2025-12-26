@extends('layouts.app')

@section('title', 'Supplier Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Supplier Details</h4>
                        <div class="btn-group">
                            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure you want to delete this supplier?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Supplier Name:</th>
                                        <td>{{ $supplier->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Phone:</th>
                                        <td>{{ $supplier->phone ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Email:</th>
                                        <td>
                                            @if ($supplier->email)
                                                <a href="mailto:{{ $supplier->email }}">{{ $supplier->email }}</a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="30%">Created At:</th>
                                        <td>{{ $supplier->created_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Updated At:</th>
                                        <td>{{ $supplier->updated_at->format('M d, Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Purchases:</th>
                                        <td>
                                            <span class="badge bg-info">{{ $supplier->purchases()->count() }}</span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        @if ($supplier->address)
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <h5>Address</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            {{ $supplier->address }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- Purchase History (Optional) -->
                        @if ($supplier->purchases()->count() > 0)
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h5>Recent Purchases</h5>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Purchase ID</th>
                                                    <th>Date</th>
                                                    <th>Amount</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($supplier->purchases()->latest()->take(5)->get() as $purchase)
                                                    <tr>
                                                        <td>#{{ $purchase->id }}</td>
                                                        <td>{{ $purchase->purchase_date->format('M d, Y') }}</td>
                                                        <td>${{ number_format($purchase->total_amount, 2) }}</td>
                                                        <td>
                                                            <span
                                                                class="badge bg-{{ $purchase->status === 'completed' ? 'success' : 'warning' }}">
                                                                {{ ucfirst($purchase->status) }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    @if ($supplier->purchases()->count() > 5)
                                        <div class="text-center mt-2">
                                            <a href="#" class="btn btn-sm btn-outline-primary">View All Purchases</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer">
                        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Suppliers
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
