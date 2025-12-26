@extends('layouts.app')

@section('title', 'Stock Report')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-boxes me-2"></i>Stock Report</h4>
                        <div>
                            <a href="{{ route('reports.stock.export.csv', request()->all()) }}"
                                class="btn btn-success btn-sm">
                                <i class="fas fa-download me-1"></i>Export CSV
                            </a>
                            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Reports
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Stock Summary -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6 class="text-primary">Total Products</h6>
                                        <h3 class="text-primary">{{ $stockSummary['total_products'] }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <h6 class="text-warning">Low Stock Items</h6>
                                        <h3 class="text-warning">{{ $stockSummary['low_stock_items'] }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-danger">
                                    <div class="card-body text-center">
                                        <h6 class="text-danger">Out of Stock</h6>
                                        <h3 class="text-danger">{{ $stockSummary['out_of_stock'] }}</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6 class="text-success">Total Inventory Value</h6>
                                        <h3 class="text-success">₹{{ number_format($stockSummary['total_value'], 2) }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form id="stockFilterForm" method="GET" action="{{ route('reports.stock') }}">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="stock_status" class="form-label">Stock Status</label>
                                                    <select class="form-select" id="stock_status" name="stock_status">
                                                        <option value="">All Items</option>
                                                        <option value="low"
                                                            {{ $stockStatus == 'low' ? 'selected' : '' }}>Low Stock</option>
                                                        <option value="out"
                                                            {{ $stockStatus == 'out' ? 'selected' : '' }}>Out of Stock
                                                        </option>
                                                        <option value="adequate"
                                                            {{ $stockStatus == 'adequate' ? 'selected' : '' }}>Adequate
                                                            Stock</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="stock_category" class="form-label">Category</label>
                                                    <select class="form-select" id="stock_category" name="category">
                                                        <option value="">All Categories</option>
                                                        @foreach ($categories as $category)
                                                            <option value="{{ $category->id }}"
                                                                {{ $categoryId == $category->id ? 'selected' : '' }}>
                                                                {{ $category->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="sort_by" class="form-label">Sort By</label>
                                                    <select class="form-select" id="sort_by" name="sort_by">
                                                        <option value="name" {{ $sortBy == 'name' ? 'selected' : '' }}>
                                                            Product Name</option>
                                                        <option value="quantity"
                                                            {{ $sortBy == 'quantity' ? 'selected' : '' }}>Quantity</option>
                                                        <option value="value" {{ $sortBy == 'value' ? 'selected' : '' }}>
                                                            Inventory Value</option>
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

                        <!-- Stock Level Chart -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Stock Levels by Category</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($products->count() > 0)
                                            <canvas id="stockChart" height="150"></canvas>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                                <p>No stock data available for the selected filters</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Stock Status Distribution</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($products->count() > 0)
                                            <canvas id="stockPieChart" height="200"></canvas>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                                <p>No data available for chart</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stock Data Table -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Inventory Details</h5>
                                        <div class="text-muted">
                                            Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}
                                            of {{ $products->total() }} products
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="stockTable">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Product Code</th>
                                                        <th>Product Name</th>
                                                        <th>Category</th>
                                                        <th>Current Stock</th>
                                                        <th>Min Stock Level</th>
                                                        <th>Unit Cost</th>
                                                        <th>Selling Price</th>
                                                        <th>Inventory Value</th>
                                                        <th>Status</th>
                                                        <th>Last Updated</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($products as $product)
                                                        @php
                                                            $inventoryValue =
                                                                ($product->stock ?? 0) * ($product->cost_price ?? 0);
                                                            $stockStatus = 'adequate';
                                                            if (($product->stock ?? 0) <= 0) {
                                                                $stockStatus = 'out_of_stock';
                                                            } elseif (
                                                                ($product->stock ?? 0) <=
                                                                ($product->min_stock ?? 0)
                                                            ) {
                                                                $stockStatus = 'low_stock';
                                                            }
                                                        @endphp
                                                        <tr>
                                                            <td>
                                                                <strong>{{ $product->code ?? 'N/A' }}</strong>
                                                            </td>
                                                            <td>{{ $product->name }}</td>
                                                            <td>
                                                                <span class="badge bg-secondary">
                                                                    {{ $product->category->name ?? 'Uncategorized' }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span
                                                                    class="fw-bold {{ $stockStatus == 'out_of_stock' ? 'text-danger' : ($stockStatus == 'low_stock' ? 'text-warning' : 'text-success') }}">
                                                                    {{ $product->stock ?? 0 }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $product->min_stock ?? 0 }}</td>
                                                            <td>₹{{ number_format($product->cost_price ?? 0, 2) }}</td>
                                                            <td>₹{{ number_format($product->selling_price ?? 0, 2) }}</td>
                                                            <td>
                                                                <strong>₹{{ number_format($inventoryValue, 2) }}</strong>
                                                            </td>
                                                            <td>
                                                                @if ($stockStatus == 'out_of_stock')
                                                                    <span class="badge bg-danger">Out of Stock</span>
                                                                @elseif($stockStatus == 'low_stock')
                                                                    <span class="badge bg-warning">Low Stock</span>
                                                                @else
                                                                    <span class="badge bg-success">Adequate</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <small class="text-muted">
                                                                    {{ $product->updated_at->format('Y-m-d H:i') }}
                                                                </small>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="10" class="text-center py-4">
                                                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                                                <p class="text-muted">No products found matching the
                                                                    selected criteria</p>
                                                                <a href="{{ route('reports.stock') }}"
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
                                        @if ($products->hasPages())
                                            <div class="d-flex justify-content-between align-items-center mt-4">
                                                <div class="text-muted">
                                                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
                                                    {{ $products->total() }} products
                                                </div>
                                                <nav>
                                                    {{ $products->appends(request()->query())->links() }}
                                                </nav>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Critical Stock Alert -->
                        @if ($stockSummary['low_stock_items'] > 0 || $stockSummary['out_of_stock'] > 0)
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="card border-warning">
                                        <div class="card-header bg-warning text-white">
                                            <h6 class="mb-0">
                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                Stock Alerts Summary
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h6 class="text-danger">Out of Stock
                                                        ({{ $stockSummary['out_of_stock'] }})</h6>
                                                    <ul class="list-unstyled">
                                                        @foreach ($products->where('stock', 0)->take(5) as $product)
                                                            <li class="text-danger">
                                                                <i class="fas fa-times-circle me-1"></i>
                                                                {{ $product->name }} ({{ $product->code ?? 'N/A' }})
                                                            </li>
                                                        @endforeach
                                                        @if ($stockSummary['out_of_stock'] > 5)
                                                            <li class="text-muted">... and
                                                                {{ $stockSummary['out_of_stock'] - 5 }} more</li>
                                                        @endif
                                                    </ul>
                                                </div>
                                                <div class="col-md-6">
                                                    <h6 class="text-warning">Low Stock
                                                        ({{ $stockSummary['low_stock_items'] }})</h6>
                                                    <ul class="list-unstyled">
                                                        @foreach ($products->where('stock', '>', 0)->where('stock', '<=', DB::raw('min_stock'))
                                                            ->take(5) as $product)
                                                            <li class="text-warning">
                                                                <i class="fas fa-exclamation-triangle me-1"></i>
                                                                {{ $product->name }} - {{ $product->stock }} left (min:
                                                                {{ $product->min_stock ?? 0 }})
                                                            </li>
                                                        @endforeach
                                                        @if ($stockSummary['low_stock_items'] > 5)
                                                            <li class="text-muted">... and
                                                                {{ $stockSummary['low_stock_items'] - 5 }} more</li>
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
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
            // Initialize charts with dynamic data
            @if ($products->count() > 0)
                // Prepare data for category chart
                const categoryData = @json(
                    $products->groupBy('category.name')->map(function ($items) {
                        return $items->sum('stock');
                    }));

                const stockCtx = document.getElementById('stockChart').getContext('2d');
                const stockChart = new Chart(stockCtx, {
                    type: 'bar',
                    data: {
                        labels: Object.keys(categoryData),
                        datasets: [{
                            label: 'Current Stock',
                            data: Object.values(categoryData),
                            backgroundColor: 'rgba(54, 162, 235, 0.8)',
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            title: {
                                display: true,
                                text: 'Stock Quantity by Category'
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Quantity'
                                }
                            }
                        }
                    }
                });

                // Prepare data for pie chart
                const adequateStock = {{ $products->where('stock', '>', DB::raw('min_stock'))->count() }};
                const lowStock =
                    {{ $products->where('stock', '>', 0)->where('stock', '<=', DB::raw('min_stock'))->count() }};
                const outOfStock = {{ $products->where('stock', 0)->count() }};

                const pieCtx = document.getElementById('stockPieChart').getContext('2d');
                const stockPieChart = new Chart(pieCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Adequate Stock', 'Low Stock', 'Out of Stock'],
                        datasets: [{
                            data: [adequateStock, lowStock, outOfStock],
                            backgroundColor: [
                                'rgba(40, 167, 69, 0.8)',
                                'rgba(255, 193, 7, 0.8)',
                                'rgba(220, 53, 69, 0.8)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                            },
                            title: {
                                display: true,
                                text: 'Stock Status Distribution'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = Math.round((value / total) * 100);
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            @endif

            // Auto-submit form when filters change
            document.getElementById('stock_status').addEventListener('change', function() {
                document.getElementById('stockFilterForm').submit();
            });

            document.getElementById('stock_category').addEventListener('change', function() {
                document.getElementById('stockFilterForm').submit();
            });

            document.getElementById('sort_by').addEventListener('change', function() {
                document.getElementById('stockFilterForm').submit();
            });

            // Add loading state to form submission
            document.getElementById('stockFilterForm').addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
                submitBtn.disabled = true;
            });

            // Export functionality with filters
            document.querySelector('a[href*="export.csv"]').addEventListener('click', function(e) {
                const form = document.getElementById('stockFilterForm');
                const exportUrl = this.href + '?' + new URLSearchParams(new FormData(form));
                this.href = exportUrl;
            });

            // Quick filter buttons
            function applyQuickFilter(status) {
                document.getElementById('stock_status').value = status;
                document.getElementById('stockFilterForm').submit();
            }

            // Add quick filter buttons
            const filterForm = document.getElementById('stockFilterForm');
            if (filterForm) {
                const quickFiltersDiv = document.createElement('div');
                quickFiltersDiv.className = 'mt-2';
                quickFiltersDiv.innerHTML = `
                    <small class="text-muted">Quick filters: </small>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="applyQuickFilter('out')">Out of Stock</button>
                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="applyQuickFilter('low')">Low Stock</button>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="applyQuickFilter('adequate')">Adequate Stock</button>
                `;
                filterForm.querySelector('.card-body').appendChild(quickFiltersDiv);
            }
        });

        // Global function for quick filters
        function applyQuickFilter(status) {
            document.getElementById('stock_status').value = status;
            document.getElementById('stockFilterForm').submit();
        }
    </script>

    <style>
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .card {
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .badge {
            font-size: 0.75em;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        .text-success {
            color: #28a745 !important;
        }
    </style>
@endsection
