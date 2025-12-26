@extends('layouts.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-gradient-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="fas fa-receipt me-2"></i>
                                Sales List
                            </h4>
                            <a href="{{ route('sales.create') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-plus-circle me-1"></i>
                                Create New Sale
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
                                            <i class="fas fa-file-invoice me-2"></i>
                                            Invoice No
                                        </th>
                                        <th>
                                            <i class="fas fa-money-bill-wave me-2"></i>
                                            Total Amount
                                        </th>
                                        <th>
                                            <i class="fas fa-percentage me-2"></i>
                                            Tax
                                        </th>
                                        <th>
                                            <i class="fas fa-tag me-2"></i>
                                            Discount
                                        </th>
                                        <th>
                                            <i class="fas fa-credit-card me-2"></i>
                                            Paid Amount
                                        </th>
                                        <th class="text-center pe-4">
                                            <i class="fas fa-cogs me-2"></i>
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sales as $sale)
                                        <tr class="transition-all">
                                            <td class="ps-4 fw-bold text-primary">
                                                <i class="fas fa-hashtag me-2 text-muted"></i>
                                                {{ $sale->invoice_no }}
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                                    ₹{{ number_format($sale->total_amount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                                                    ₹{{ number_format($sale->tax, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                                    ₹{{ number_format($sale->discount, 2) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                                    ₹{{ number_format($sale->total_amount, 2) }}
                                                </span>
                                            </td>
                                            <td class="text-center pe-4">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('sales.show', $sale->id) }}"
                                                        class="btn btn-outline-info rounded-start" data-bs-toggle="tooltip"
                                                        title="View Details">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('sales.edit', $sale->id) }}"
                                                        class="btn btn-outline-warning" data-bs-toggle="tooltip"
                                                        title="Edit Sale">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('sales.destroy', $sale->id) }}" method="POST"
                                                        class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this sale?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger rounded-end"
                                                            data-bs-toggle="tooltip" title="Delete Sale">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="empty-state">
                                                    <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                                    <h5 class="text-muted">No sales found</h5>
                                                    <p class="text-muted">Get started by creating your first sale</p>
                                                    <a href="{{ route('sales.create') }}" class="btn btn-primary mt-2">
                                                        <i class="fas fa-plus me-1"></i>
                                                        Create Sale
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($sales->hasPages())
                            <div class="card-footer bg-transparent border-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted small">
                                        <i class="fas fa-list me-1"></i>
                                        Showing {{ $sales->firstItem() ?? 0 }} to {{ $sales->lastItem() ?? 0 }} of
                                        {{ $sales->total() }} entries
                                    </div>
                                    <nav>
                                        {{ $sales->links('vendor.pagination.bootstrap-5') }}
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
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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
