@extends('layouts.app')

@section('title', 'Profit Analysis')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Profit Analysis</h4>
                        <div>
                            <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left me-1"></i>Back to Reports
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Date Range Filter -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form id="profitFilterForm" method="GET" action="{{ route('reports.profit') }}">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="profit_date_from" class="form-label">From Date</label>
                                                    <input type="date" class="form-control" id="profit_date_from"
                                                        name="date_from" value="{{ $dateFrom }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="profit_date_to" class="form-label">To Date</label>
                                                    <input type="date" class="form-control" id="profit_date_to"
                                                        name="date_to" value="{{ $dateTo }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="profit_category" class="form-label">Category</label>
                                                    <select class="form-select" id="profit_category" name="category">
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
                                                        <i class="fas fa-chart-line me-1"></i>Generate Report
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Profit Summary -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body text-center">
                                        <h6 class="text-success">Total Revenue</h6>
                                        <h3 class="text-success">
                                            ₹{{ number_format($profitData['summary']['total_revenue'], 2) }}</h3>
                                        <small class="text-muted">Gross Sales</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-warning">
                                    <div class="card-body text-center">
                                        <h6 class="text-warning">Total Cost</h6>
                                        <h3 class="text-warning">
                                            ₹{{ number_format($profitData['summary']['total_cost'], 2) }}</h3>
                                        <small class="text-muted">COGS</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body text-center">
                                        <h6 class="text-primary">Gross Profit</h6>
                                        <h3 class="text-primary">
                                            ₹{{ number_format($profitData['summary']['gross_profit'], 2) }}</h3>
                                        <small class="text-muted">Revenue - COGS</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-info">
                                    <div class="card-body text-center">
                                        <h6 class="text-info">Profit Margin</h6>
                                        <h3 class="text-info">
                                            {{ number_format($profitData['summary']['profit_margin'], 1) }}%</h3>
                                        <small class="text-muted">Gross Profit %</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Profit Charts -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Profit Trend (Last 6 Months)</h5>
                                    </div>
                                    <div class="card-body">
                                        @if (count($profitData['monthly_trend']) > 0)
                                            <canvas id="profitTrendChart" height="120"></canvas>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-chart-line fa-3x mb-3"></i>
                                                <p>No profit trend data available</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Profit by Category</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($profitData['category_profit']->count() > 0)
                                            <canvas id="profitCategoryChart" height="200"></canvas>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-chart-pie fa-3x mb-3"></i>
                                                <p>No category profit data available</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Detailed Profit Table -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Profit Analysis by Product</h5>
                                        <div class="text-muted">
                                            {{ $profitData['products']->count() }} products analyzed
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="profitTable">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Product</th>
                                                        <th>Category</th>
                                                        <th>Units Sold</th>
                                                        <th>Revenue</th>
                                                        <th>COGS</th>
                                                        <th>Gross Profit</th>
                                                        <th>Profit Margin</th>
                                                        <th>Performance</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($profitData['products'] as $product)
                                                        @php
                                                            $profitMargin =
                                                                $product->total_revenue > 0
                                                                    ? (($product->total_revenue -
                                                                            $product->total_cost) /
                                                                            $product->total_revenue) *
                                                                        100
                                                                    : 0;
                                                            $performance = 'poor';
                                                            $badgeClass = 'danger';

                                                            if ($profitMargin >= 30) {
                                                                $performance = 'excellent';
                                                                $badgeClass = 'success';
                                                            } elseif ($profitMargin >= 20) {
                                                                $performance = 'good';
                                                                $badgeClass = 'primary';
                                                            } elseif ($profitMargin >= 10) {
                                                                $performance = 'average';
                                                                $badgeClass = 'warning';
                                                            }
                                                        @endphp
                                                        <tr>
                                                            <td>
                                                                <strong>{{ $product->name }}</strong>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-secondary">
                                                                    {{ $product->category->name ?? 'Uncategorized' }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $product->total_quantity }}</td>
                                                            <td>₹{{ number_format($product->total_revenue, 2) }}</td>
                                                            <td>₹{{ number_format($product->total_cost, 2) }}</td>
                                                            <td
                                                                class="text-{{ $profitMargin >= 0 ? 'success' : 'danger' }}">
                                                                <strong>₹{{ number_format($product->total_revenue - $product->total_cost, 2) }}</strong>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-{{ $badgeClass }}">
                                                                    {{ number_format($profitMargin, 1) }}%
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-{{ $badgeClass }}">
                                                                    {{ ucfirst($performance) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center py-4">
                                                                <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                                                                <p class="text-muted">No profit data available for the
                                                                    selected period</p>
                                                                <a href="{{ route('reports.profit') }}"
                                                                    class="btn btn-primary">
                                                                    Clear Filters
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Performance Summary -->
                                        @if ($profitData['products']->count() > 0)
                                            <div class="row mt-4">
                                                <div class="col-md-12">
                                                    <div class="card border-info">
                                                        <div class="card-header bg-info text-white">
                                                            <h6 class="mb-0">Performance Summary</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row text-center">
                                                                <div class="col-md-3">
                                                                    @php
                                                                        $excellentCount = $profitData['products']
                                                                            ->filter(function ($product) {
                                                                                $margin =
                                                                                    $product->total_revenue > 0
                                                                                        ? (($product->total_revenue -
                                                                                                $product->total_cost) /
                                                                                                $product->total_revenue) *
                                                                                            100
                                                                                        : 0;
                                                                                return $margin >= 30;
                                                                            })
                                                                            ->count();
                                                                    @endphp
                                                                    <h5 class="text-success">{{ $excellentCount }}</h5>
                                                                    <small>Excellent (≥30%)</small>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    @php
                                                                        $goodCount = $profitData['products']
                                                                            ->filter(function ($product) {
                                                                                $margin =
                                                                                    $product->total_revenue > 0
                                                                                        ? (($product->total_revenue -
                                                                                                $product->total_cost) /
                                                                                                $product->total_revenue) *
                                                                                            100
                                                                                        : 0;
                                                                                return $margin >= 20 && $margin < 30;
                                                                            })
                                                                            ->count();
                                                                    @endphp
                                                                    <h5 class="text-primary">{{ $goodCount }}</h5>
                                                                    <small>Good (20-29%)</small>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    @php
                                                                        $averageCount = $profitData['products']
                                                                            ->filter(function ($product) {
                                                                                $margin =
                                                                                    $product->total_revenue > 0
                                                                                        ? (($product->total_revenue -
                                                                                                $product->total_cost) /
                                                                                                $product->total_revenue) *
                                                                                            100
                                                                                        : 0;
                                                                                return $margin >= 10 && $margin < 20;
                                                                            })
                                                                            ->count();
                                                                    @endphp
                                                                    <h5 class="text-warning">{{ $averageCount }}</h5>
                                                                    <small>Average (10-19%)</small>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    @php
                                                                        $poorCount = $profitData['products']
                                                                            ->filter(function ($product) {
                                                                                $margin =
                                                                                    $product->total_revenue > 0
                                                                                        ? (($product->total_revenue -
                                                                                                $product->total_cost) /
                                                                                                $product->total_revenue) *
                                                                                            100
                                                                                        : 0;
                                                                                return $margin < 10;
                                                                            })
                                                                            ->count();
                                                                    @endphp
                                                                    <h5 class="text-danger">{{ $poorCount }}</h5>
                                                                    <small>Poor (<10%)< /small>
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

                        <!-- Top Performers -->
                        @if ($profitData['products']->count() > 0)
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="card border-success">
                                        <div class="card-header bg-success text-white">
                                            <h6 class="mb-0"><i class="fas fa-trophy me-1"></i>Top 5 Products by Profit
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @foreach ($profitData['products']->sortByDesc(function ($product) {
                return $product->total_revenue - $product->total_cost;
            })->take(5) as $product)
                                                @php
                                                    $profit = $product->total_revenue - $product->total_cost;
                                                    $margin =
                                                        $product->total_revenue > 0
                                                            ? ($profit / $product->total_revenue) * 100
                                                            : 0;
                                                @endphp
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <h6 class="mb-0">{{ $product->name }}</h6>
                                                        <small
                                                            class="text-muted">{{ $product->category->name ?? 'Uncategorized' }}</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <strong
                                                            class="text-success">₹{{ number_format($profit, 2) }}</strong>
                                                        <div class="text-success small">
                                                            {{ number_format($margin, 1) }}% margin
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-primary">
                                        <div class="card-header bg-primary text-white">
                                            <h6 class="mb-0"><i class="fas fa-star me-1"></i>Top 5 Products by Margin
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @foreach ($profitData['products']->filter(function ($product) {
                return $product->total_revenue > 0;
            })->sortByDesc(function ($product) {
                return (($product->total_revenue - $product->total_cost) / $product->total_revenue) * 100;
            })->take(5) as $product)
                                                @php
                                                    $profit = $product->total_revenue - $product->total_cost;
                                                    $margin = ($profit / $product->total_revenue) * 100;
                                                @endphp
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <h6 class="mb-0">{{ $product->name }}</h6>
                                                        <small class="text-muted">{{ $product->total_quantity }} units
                                                            sold</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <strong
                                                            class="text-primary">{{ number_format($margin, 1) }}%</strong>
                                                        <div class="text-muted small">
                                                            ₹{{ number_format($profit, 2) }} profit
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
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
            // Initialize profit trend chart with dynamic data
            @if (count($profitData['monthly_trend']) > 0)
                const trendCtx = document.getElementById('profitTrendChart').getContext('2d');

                const monthlyLabels = @json(
                    $profitData['monthly_trend']->map(function ($item) {
                        return \Carbon\Carbon::create($item->year, $item->month)->format('M Y');
                    }));

                const monthlyRevenue = @json($profitData['monthly_trend']->pluck('revenue'));

                const profitTrendChart = new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: monthlyLabels,
                        datasets: [{
                            label: 'Revenue',
                            data: monthlyRevenue,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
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
                                text: 'Revenue Trend - Last 6 Months'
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

            // Initialize category profit chart with dynamic data
            @if ($profitData['category_profit']->count() > 0)
                const categoryCtx = document.getElementById('profitCategoryChart').getContext('2d');

                const categoryLabels = @json($profitData['category_profit']->pluck('name'));
                const categoryProfit = @json($profitData['category_profit']->pluck('profit'));

                const profitCategoryChart = new Chart(categoryCtx, {
                    type: 'doughnut',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            data: categoryProfit,
                            backgroundColor: [
                                '#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1',
                                '#e83e8c', '#fd7e14', '#20c997', '#6610f2', '#6f42c1'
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
                                text: 'Profit by Category'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.parsed || 0;
                                        return label + ': ₹' + value.toLocaleString();
                                    }
                                }
                            }
                        }
                    }
                });
            @endif

            // Auto-submit form when dates change
            document.getElementById('profit_date_from').addEventListener('change', function() {
                document.getElementById('profitFilterForm').submit();
            });

            document.getElementById('profit_date_to').addEventListener('change', function() {
                document.getElementById('profitFilterForm').submit();
            });

            document.getElementById('profit_category').addEventListener('change', function() {
                document.getElementById('profitFilterForm').submit();
            });

            // Add loading state to form submission
            document.getElementById('profitFilterForm').addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Generating...';
                submitBtn.disabled = true;
            });
        });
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

        .text-success {
            color: #28a745 !important;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        .text-primary {
            color: #007bff !important;
        }
    </style>
@endsection
