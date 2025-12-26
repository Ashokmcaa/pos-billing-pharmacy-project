@extends('layouts.app')

@section('title', 'Reports Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-chart-line me-2"></i>Reports Dashboard</h4>
                    </div>
                    <div class="card-body">
                        <!-- Quick Stats -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card border-primary">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title text-primary">Today's Sales</h6>
                                                <h3 class="text-primary">
                                                    ₹{{ number_format($quickStats['today_sales']['amount'], 2) }}</h3>
                                                <small
                                                    class="text-{{ $quickStats['today_sales']['trend'] === 'up' ? 'success' : 'danger' }}">
                                                    <i
                                                        class="fas fa-arrow-{{ $quickStats['today_sales']['trend'] === 'up' ? 'up' : 'down' }} me-1"></i>
                                                    {{ number_format(abs($quickStats['today_sales']['change']), 1) }}% vs
                                                    yesterday
                                                </small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-success">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title text-success">Monthly Sales</h6>
                                                <h3 class="text-success">
                                                    ₹{{ number_format($quickStats['month_sales']['amount'], 2) }}</h3>
                                                <small
                                                    class="text-{{ $quickStats['month_sales']['trend'] === 'up' ? 'success' : 'danger' }}">
                                                    <i
                                                        class="fas fa-arrow-{{ $quickStats['month_sales']['trend'] === 'up' ? 'up' : 'down' }} me-1"></i>
                                                    {{ number_format(abs($quickStats['month_sales']['change']), 1) }}% vs
                                                    last month
                                                </small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-chart-bar fa-2x text-success"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-warning">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title text-warning">Stock Alerts</h6>
                                                <h3 class="text-warning">
                                                    {{ $quickStats['low_stock'] + $quickStats['out_of_stock'] }}</h3>
                                                <small class="text-muted">
                                                    {{ $quickStats['low_stock'] }} low, {{ $quickStats['out_of_stock'] }}
                                                    out
                                                </small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-exclamation-triangle fa-2x text-warning"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between">
                                            <div>
                                                <h6 class="card-title text-info">Avg Order Value</h6>
                                                <h3 class="text-info">
                                                    ₹{{ number_format($quickStats['average_order_value'], 2) }}</h3>
                                                <small class="text-muted">
                                                    {{ $quickStats['total_orders_today'] }} orders today
                                                </small>
                                            </div>
                                            <div class="align-self-center">
                                                <i class="fas fa-shopping-bag fa-2x text-info"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Report Cards -->
                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card h-100 border-primary">
                                    <div class="card-body text-center">
                                        <div class="text-primary mb-3">
                                            <i class="fas fa-shopping-cart fa-3x"></i>
                                        </div>
                                        <h5 class="card-title">Sales Report</h5>
                                        <p class="card-text">Comprehensive sales analysis and performance metrics</p>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="{{ route('reports.sales') }}" class="btn btn-primary w-100">
                                            View Sales Report
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card h-100 border-success">
                                    <div class="card-body text-center">
                                        <div class="text-success mb-3">
                                            <i class="fas fa-calendar-day fa-3x"></i>
                                        </div>
                                        <h5 class="card-title">Daily Sales</h5>
                                        <p class="card-text">Daily sales breakdown and performance tracking</p>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="{{ route('reports.sales.daily') }}" class="btn btn-success w-100">
                                            View Daily Sales
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card h-100 border-warning">
                                    <div class="card-body text-center">
                                        <div class="text-warning mb-3">
                                            <i class="fas fa-boxes fa-3x"></i>
                                        </div>
                                        <h5 class="card-title">Stock Report</h5>
                                        <p class="card-text">Inventory levels and stock movement analysis</p>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="{{ route('reports.stock') }}" class="btn btn-warning w-100">
                                            View Stock Report
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-3 mb-4">
                                <div class="card h-100 border-info">
                                    <div class="card-body text-center">
                                        <div class="text-info mb-3">
                                            <i class="fas fa-chart-pie fa-3x"></i>
                                        </div>
                                        <h5 class="card-title">Profit Analysis</h5>
                                        <p class="card-text">Profit margins and financial performance</p>
                                    </div>
                                    <div class="card-footer bg-transparent">
                                        <a href="{{ route('reports.profit') }}" class="btn btn-info w-100">
                                            View Profit Report
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Dashboard Widgets -->
                        <div class="row mt-4">
                            <!-- Sales Trend Chart -->
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Sales Trend (Last 30 Days)</h5>
                                    </div>
                                    <div class="card-body">
                                        @if (count($salesTrend['labels']) > 0)
                                            <canvas id="salesTrendChart" height="120"></canvas>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-chart-line fa-3x mb-3"></i>
                                                <p>No sales data available for the last 30 days</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Top Products -->
                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Top Selling Products</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($topProducts->count() > 0)
                                            @foreach ($topProducts as $product)
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <h6 class="mb-0">{{ $product->name }}</h6>
                                                        <small class="text-muted">{{ $product->code ?? 'N/A' }}</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <strong>{{ $product->total_sold }} units</strong>
                                                        <div class="text-success small">
                                                            ₹{{ number_format($product->total_revenue, 2) }}
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="fas fa-box-open fa-2x mb-2"></i>
                                                <p>No sales data available</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stock Alerts and Category Performance -->
                        <div class="row mt-4">
                            <!-- Stock Alerts -->
                            <div class="col-md-6">
                                <div class="card border-warning">
                                    <div class="card-header bg-warning text-white">
                                        <h5 class="mb-0">Stock Alerts</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($stockAlerts->count() > 0)
                                            @foreach ($stockAlerts as $product)
                                                <div
                                                    class="alert alert-{{ $product->stock_status === 'out_of_stock' ? 'danger' : 'warning' }} mb-2 py-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <strong>{{ $product->name }}</strong>
                                                            <small
                                                                class="d-block text-muted">{{ $product->category->name ?? 'Uncategorized' }}</small>
                                                        </div>
                                                        <div class="text-end">
                                                            <span
                                                                class="badge bg-{{ $product->stock_status === 'out_of_stock' ? 'danger' : 'warning' }}">
                                                                {{ $product->stock ?? 0 }} in stock
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                                <p>No stock alerts at this time</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Category Performance -->
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Category Performance</h5>
                                    </div>
                                    <div class="card-body">
                                        @if ($categoryPerformance->count() > 0)
                                            @foreach ($categoryPerformance as $category)
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <div>
                                                        <h6 class="mb-0">{{ $category->name }}</h6>
                                                        <small class="text-muted">{{ $category->order_count }}
                                                            orders</small>
                                                    </div>
                                                    <div class="text-end">
                                                        <strong>₹{{ number_format($category->total_revenue, 2) }}</strong>
                                                        <div class="text-success small">
                                                            {{ $category->total_sold }} units sold
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="fas fa-chart-pie fa-2x mb-2"></i>
                                                <p>No category performance data available</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Metrics Section -->
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Inventory Summary</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <h4 class="text-primary">{{ $quickStats['total_products'] }}</h4>
                                                <small class="text-muted">Total Products</small>
                                            </div>
                                            <div class="col-4">
                                                <h4 class="text-warning">{{ $quickStats['low_stock'] }}</h4>
                                                <small class="text-muted">Low Stock</small>
                                            </div>
                                            <div class="col-4">
                                                <h4 class="text-danger">{{ $quickStats['out_of_stock'] }}</h4>
                                                <small class="text-muted">Out of Stock</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Today's Activity</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <h4 class="text-success">{{ $quickStats['total_orders_today'] }}</h4>
                                                <small class="text-muted">Orders Today</small>
                                            </div>
                                            <div class="col-6">
                                                <h4 class="text-info">
                                                    ₹{{ number_format($quickStats['today_sales']['amount'], 2) }}</h4>
                                                <small class="text-muted">Revenue Today</small>
                                            </div>
                                        </div>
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
            // Sales Trend Chart
            @if (count($salesTrend['labels']) > 0)
                const trendCtx = document.getElementById('salesTrendChart').getContext('2d');
                const salesTrendChart = new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: @json($salesTrend['labels']),
                        datasets: [{
                            label: 'Sales Amount',
                            data: @json($salesTrend['sales']),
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
                                display: false
                            },
                            title: {
                                display: true,
                                text: 'Daily Sales Trend'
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

            // Auto-refresh dashboard every 5 minutes
            setTimeout(function() {
                window.location.reload();
            }, 300000); // 5 minutes
        });
    </script>
@endsection
