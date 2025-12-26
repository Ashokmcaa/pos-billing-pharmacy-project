@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-gradient-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-boxes me-2"></i>
                                Batches List
                            </h4>
                            <a href="{{ route('batches.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus-circle me-1"></i>
                                Add New Batch
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="ps-4">
                                            <i class="fas fa-hashtag me-2"></i>
                                            #
                                        </th>
                                        <th>
                                            <i class="fas fa-cube me-2"></i>
                                            Product
                                        </th>
                                        <th>
                                            <i class="fas fa-barcode me-2"></i>
                                            Batch No
                                        </th>
                                        <th>
                                            <i class="fas fa-calendar-alt me-2"></i>
                                            Expiry Date
                                        </th>
                                        <th>
                                            <i class="fas fa-boxes me-2"></i>
                                            Stock
                                        </th>
                                        <th>
                                            <i class="fas fa-tag me-2"></i>
                                            Cost Price
                                        </th>
                                        <th>
                                            <i class="fas fa-money-bill-wave me-2"></i>
                                            Selling Price
                                        </th>
                                        <th class="text-center pe-4">
                                            <i class="fas fa-cogs me-2"></i>
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($batches as $batch)
                                        <tr class="transition-all">
                                            <td class="ps-4 fw-bold text-primary">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary bg-opacity-10 rounded p-2 me-3">
                                                        <i class="fas fa-cube text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">{{ $batch->product->name }}</div>
                                                        <small class="text-muted">Product ID:
                                                            {{ $batch->product->id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 fs-6">
                                                    {{ $batch->batch_no }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($batch->expiry_date)
                                                    @php
                                                        $expiryDate = \Carbon\Carbon::parse($batch->expiry_date);
                                                        $isExpired = $expiryDate->isPast();
                                                        $isNearExpiry = $expiryDate->diffInDays(now()) <= 30;
                                                    @endphp
                                                    <span
                                                        class="badge
                                                        {{ $isExpired ? 'bg-danger' : ($isNearExpiry ? 'bg-warning' : 'bg-success') }}
                                                        bg-opacity-10 text-{{ $isExpired ? 'danger' : ($isNearExpiry ? 'warning' : 'success') }}
                                                        border border-{{ $isExpired ? 'danger' : ($isNearExpiry ? 'warning' : 'success') }} border-opacity-25"
                                                        data-bs-toggle="tooltip"
                                                        title="{{ $isExpired ? 'Expired' : ($isNearExpiry ? 'Expiring soon' : 'Valid') }}">
                                                        {{ $expiryDate->format('d-m-Y') }}
                                                        @if ($isExpired)
                                                            <i class="fas fa-exclamation-triangle ms-1"></i>
                                                        @elseif($isNearExpiry)
                                                            <i class="fas fa-clock ms-1"></i>
                                                        @else
                                                            <i class="fas fa-check ms-1"></i>
                                                        @endif
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border">No expiry</span>
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $stockLevel = $batch->stock;
                                                    $stockClass =
                                                        $stockLevel == 0
                                                            ? 'danger'
                                                            : ($stockLevel <= 10
                                                                ? 'warning'
                                                                : 'success');
                                                    $stockText =
                                                        $stockLevel == 0
                                                            ? 'Out of Stock'
                                                            : ($stockLevel <= 10
                                                                ? 'Low Stock'
                                                                : 'In Stock');
                                                @endphp
                                                <span
                                                    class="badge bg-{{ $stockClass }} bg-opacity-10 text-{{ $stockClass }} border border-{{ $stockClass }} border-opacity-25"
                                                    data-bs-toggle="tooltip" title="{{ $stockText }}">
                                                    {{ $batch->stock }}
                                                    @if ($stockLevel == 0)
                                                        <i class="fas fa-times-circle ms-1"></i>
                                                    @elseif($stockLevel <= 10)
                                                        <i class="fas fa-exclamation-triangle ms-1"></i>
                                                    @else
                                                        <i class="fas fa-check-circle ms-1"></i>
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                                                    <i class="fas fa-rupee-sign me-1"></i>
                                                    {{ number_format($batch->cost_price, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                                    <i class="fas fa-rupee-sign me-1"></i>
                                                    {{ number_format($batch->selling_price, 2) }}
                                                </span>
                                            </td>
                                            <td class="text-center pe-4">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('batches.edit', $batch->id) }}"
                                                        class="btn btn-outline-warning rounded-start"
                                                        data-bs-toggle="tooltip" title="Edit Batch">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('batches.destroy', $batch->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this batch?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger rounded-end"
                                                            data-bs-toggle="tooltip" title="Delete Batch">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                                                    <h5 class="text-muted">No batches found</h5>
                                                    <p class="text-muted">Get started by adding your first batch</p>
                                                    <a href="{{ route('batches.create') }}" class="btn btn-primary mt-2">
                                                        <i class="fas fa-plus me-1"></i>
                                                        Add Batch
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($batches->hasPages())
                            <div class="card-footer bg-transparent border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
                                        <i class="fas fa-list me-1"></i>
                                        Showing {{ $batches->firstItem() ?? 0 }} to {{ $batches->lastItem() ?? 0 }} of
                                        {{ $batches->total() }} entries
                                    </div>
                                    <nav>
                                        {{ $batches->links('vendor.pagination.bootstrap-5') }}
                                    </nav>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        }

        .table-hover tbody tr {
            transition: all 0.3s ease;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.1) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-dark {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%) !important;
            border: none;
        }

        .table-dark th {
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 1rem 0.75rem;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .btn-group .btn {
            border-radius: 0;
            padding: 0.375rem 0.75rem;
        }

        .btn-group .btn:first-child {
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
        }

        .btn-group .btn:last-child {
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }

        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .empty-state {
            padding: 2rem 0;
        }

        .card {
            border-radius: 1rem;
            overflow: hidden;
        }

        .card-header {
            border-bottom: none;
        }

        .table> :not(caption)>*>* {
            padding: 1rem 0.75rem;
        }

        .transition-all {
            transition: all 0.3s ease-in-out;
        }

        .bg-primary.bg-opacity-10 {
            background-color: rgba(13, 110, 253, 0.1) !important;
        }

        .fs-6 {
            font-size: 0.9rem !important;
        }
    </style>

    <script>
        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })
        });
    </script>
@endsection
