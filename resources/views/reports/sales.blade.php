@extends('layouts.app')

@section('title', 'Sales Report')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Sales Report</h4>
                        <div>
                            <a href="{{ route('reports.sales.export.csv', request()->all()) }}"
                                class="btn btn-success btn-sm">
                                <i class="fas fa-download me-1"></i>Export CSV
                            </a>
                            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Reports
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form id="salesFilterForm" method="GET" action="{{ route('reports.sales') }}">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="date_from" class="form-label">From Date</label>
                                                    <input type="date" class="form-control" id="date_from"
                                                        name="date_from" value="{{ $dateFrom }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="date_to" class="form-label">To Date</label>
                                                    <input type="date" class="form-control" id="date_to" name="date_to"
                                                        value="{{ $dateTo }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="category" class="form-label">Category</label>
                                                    <select class="form-select" id="category" name="category">
                                                        <option value="">All Categories</option>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}"
                                                                {{ $categoryId == $category->id ? 'selected' : '' }}>
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3 d-flex align-items-end">
                                                    <button type="submit" class="btn btn-primary w-100">
                                                        <i class="fas fa-filter me-1"></i>Apply Filters
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Summary Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Total Sales</h6>
                                                <h3>₹{{ number_format($summary['total_sales'], 2) }}</h3>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-dollar-sign fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Total Orders</h6>
                                                <h3>{{ $summary['total_orders'] }}</h3>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-shopping-bag fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Average Order</h6>
                                                <h3>₹{{ number_format($summary['average_order'], 2) }}</h3>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-calculator fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title">Top Product</h6>
                                                <h6>{{ $summary['top_product'] }}</h6>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-star fa-2x"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sales Chart -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Sales Trend ({{ $dateFrom }} to {{ $dateTo }})</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($sales->count() > 0)
                                            <canvas id="salesChart" height="100"></canvas>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-chart-line fa-3x mb-3"></i>
                                                <p>No sales data available for the selected period</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Sales Data Table -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Sales Details</h5>
                                        <div class="text-muted">
                                            Showing {{ $sales->firstItem() ?? 0 }} - {{ $sales->lastItem() ?? 0 }} of
                                            {{ $sales->total() }} records
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="salesTable">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Invoice No</th>
                                                        <th>Customer</th>
                                                        <th>Product</th>
                                                        <th>Quantity</th>
                                                        <th>Unit Price</th>
                                                        <th>Total Amount</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($sales as $sale)
                                                        @foreach ($sale->saleItems as $item)
                                                            <tr>
                                                                <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                                                                <td>
                                                                    <strong>{{ $sale->invoice_no ?? 'N/A' }}</strong>
                                                                </td>
                                                                <td>{{ $sale->customer->name ?? 'Walk-in Customer' }}</td>
                                                                <td>
                                                                    {{ $item->product->name ?? 'N/A' }}
                                                                    @if ($item->product->category)
                                                                        <br><small
                                                                            class="text-muted">{{ $item->product->category->name }}</small>
                                                                    @endif
                                                                </td>
                                                                <td>{{ $item->quantity }}</td>
                                                                <td>₹{{ number_format($item->unit_price, 2) }}</td>
                                                                <td>
                                                                    <strong>₹{{ number_format($item->quantity * $item->unit_price, 2) }}</strong>
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('sales.show', $sale->id) }}"
                                                                        class="btn btn-sm btn-outline-primary"
                                                                        title="View Sale Details">
                                                                        <i class="fas fa-eye"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center py-4">
                                                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                                                <p class="text-muted">No sales records found for the
                                                                    selected criteria</p>
                                                                <a href="{{ route('reports.sales') }}"
                                                                    class="btn btn-primary">
                                                                    Clear Filters
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination -->
                                        @if ($sales->hasPages())
                                            <div class="d-flex justify-content-between align-items-center mt-4">
                                                <div class="text-muted">
                                                    Showing {{ $sales->firstItem() }} to {{ $sales->lastItem() }} of
                                                    {{ $sales->total() }} results
                                                </div>
                                                <nav>
                                                    {{ $sales->appends(request()->query())->links() }}
                                                </nav>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize chart with dynamic data
            @if ($sales->count() > 0)
                const ctx = document.getElementById('salesChart').getContext('2d');

                // Prepare chart data from actual sales
                const salesData = @json($sales->pluck('total_amount'));
                const dates = @json(
                    $sales->pluck('created_at')->map(function ($date) {
                        return \Carbon\Carbon::parse($date)->format('M d');
                    }));

                const salesChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [{
                            label: 'Sales Amount (₹)',
                            data: salesData,
                            borderColor: '#007bff',
                            backgroundColor: 'rgba(0, 123, 255, 0.1)',
                            tension: 0.4,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            title: {
                                display: true,
                                text: 'Sales Trend - {{ $dateFrom }} to {{ $dateTo }}'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return '₹' + context.parsed.y.toLocaleString();
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) {
                                        return '₹' + value.toLocaleString();
                                    }
                                }
                            }
                        }
                    }
                });
            @endif

            // Auto-submit form when dates change
            document.getElementById('date_from').addEventListener('change', function() {
                document.getElementById('salesFilterForm').submit();
            });

            document.getElementById('date_to').addEventListener('change', function() {
                document.getElementById('salesFilterForm').submit();
            });

            document.getElementById('category').addEventListener('change', function() {
                document.getElementById('salesFilterForm').submit();
            });

            // Add loading state to form submission
            document.getElementById('salesFilterForm').addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
                submitBtn.disabled = true;
            });

            // Export functionality with filters
            document.querySelector('a[href*="export.csv"]').addEventListener('click', function(e) {
                const form = document.getElementById('salesFilterForm');
                const exportUrl = this.href + '?' + new URLSearchParams(new FormData(form));
                this.href = exportUrl;
            });
        });
    </script>

    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
        }
    </style>
@endsection
