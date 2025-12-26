@extends('layouts.app')

@section('title', 'Daily Sales Report')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-calendar-day me-2"></i>Daily Sales Report</h4>
                        <div>
                            <a href="{{ route('reports.sales.export.csv', array_merge(request()->all(), ['daily' => true])) }}"
                                class="btn btn-success btn-sm">
                                <i class="fas fa-download me-1"></i>Export CSV
                            </a>
                            <a href="{{ route('reports.sales') }}" class="btn btn-info btn-sm">
                                <i class="fas fa-chart-line me-1"></i>Full Sales Report
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <!-- Date Selector -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-body">
                                        <form id="dailySalesForm" method="GET"
                                            action="{{ route('reports.sales.daily') }}">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label for="selected_date" class="form-label">Select Date</label>
                                                    <input type="date" class="form-control" id="selected_date"
                                                        name="selected_date" value="{{ $selectedDate }}">
                                                </div>
                                                <div class="col-md-4">
                                                    <label for="compare_date" class="form-label">Compare With</label>
                                                    <input type="date" class="form-control" id="compare_date"
                                                        name="compare_date" value="{{ $compareDate }}">
                                                </div>
                                                <div class="col-md-4 d-flex align-items-end">
                                                    <button type="submit" class="btn btn-primary w-100">
                                                        <i class="fas fa-sync me-1"></i>Load Data
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Daily Summary -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h6>Today's Sales</h6>
                                        <h3>₹{{ number_format($summary['today_total'], 2) }}</h3>
                                        @if ($compareDate && isset($summary['comparison']['total_change']))
                                            <small
                                                class="text-{{ $summary['comparison']['total_change'] >= 0 ? 'success' : 'danger' }}">
                                                <i
                                                    class="fas fa-arrow-{{ $summary['comparison']['total_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                {{ number_format(abs($summary['comparison']['total_change']), 1) }}% vs
                                                comparison date
                                            </small>
                                        @else
                                            <small class="text-muted">No comparison data</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h6>Orders Today</h6>
                                        <h3>{{ $summary['today_orders'] }}</h3>
                                        @if ($compareDate && isset($summary['comparison']['orders_change']))
                                            <small
                                                class="text-{{ $summary['comparison']['orders_change'] >= 0 ? 'success' : 'danger' }}">
                                                <i
                                                    class="fas fa-arrow-{{ $summary['comparison']['orders_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                {{ number_format(abs($summary['comparison']['orders_change']), 1) }}% vs
                                                comparison date
                                            </small>
                                        @else
                                            <small class="text-muted">No comparison data</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h6>Average Order Value</h6>
                                        <h3>₹{{ number_format($summary['today_average'], 2) }}</h3>
                                        @if ($compareDate && isset($summary['comparison']['average_change']))
                                            <small
                                                class="text-{{ $summary['comparison']['average_change'] >= 0 ? 'success' : 'danger' }}">
                                                <i
                                                    class="fas fa-arrow-{{ $summary['comparison']['average_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                {{ number_format(abs($summary['comparison']['average_change']), 1) }}% vs
                                                comparison date
                                            </small>
                                        @else
                                            <small class="text-muted">No comparison data</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-warning text-white">
                                    <div class="card-body text-center">
                                        <h6>Products Sold</h6>
                                        <h3>{{ $summary['today_products'] }}</h3>
                                        @if ($compareDate && isset($summary['comparison']['products_change']))
                                            <small
                                                class="text-{{ $summary['comparison']['products_change'] >= 0 ? 'success' : 'danger' }}">
                                                <i
                                                    class="fas fa-arrow-{{ $summary['comparison']['products_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                {{ number_format(abs($summary['comparison']['products_change']), 1) }}% vs
                                                comparison date
                                            </small>
                                        @else
                                            <small class="text-muted">No comparison data</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Hourly Sales Chart -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0">Hourly Sales Breakdown -
                                            {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}</h5>
                                    </div>
                                    <div class="card-body">
                                        @if (count($hourlyData) > 0)
                                            <canvas id="hourlyChart" height="100"></canvas>
                                        @else
                                            <div class="text-center text-muted py-4">
                                                <i class="fas fa-chart-bar fa-3x mb-3"></i>
                                                <p>No hourly sales data available for the selected date</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Daily Sales Table -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Sales Details -
                                            {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}</h5>
                                        <span class="badge bg-primary">{{ $dailySales->count() }} orders</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-hover" id="dailySalesTable">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Time</th>
                                                        <th>Invoice No</th>
                                                        <th>Customer</th>
                                                        <th>Items</th>
                                                        <th>Amount</th>
                                                        <th>Payment Method</th>
                                                        <th>Status</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($dailySales as $sale)
                                                        <tr>
                                                            <td>{{ $sale->created_at->format('H:i A') }}</td>
                                                            <td>
                                                                <strong>{{ $sale->invoice_no ?? 'N/A' }}</strong>
                                                            </td>
                                                            <td>{{ $sale->customer->name ?? 'Walk-in Customer' }}</td>
                                                            <td>
                                                                <span class="badge bg-info">{{ $sale->saleItems->count() }}
                                                                    items</span>
                                                                <br>
                                                                <small class="text-muted">
                                                                    {{ $sale->saleItems->sum('quantity') }} units
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <strong>₹{{ number_format($sale->total_amount, 2) }}</strong>
                                                            </td>
                                                            <td>
                                                                <span
                                                                    class="badge bg-{{ $sale->payment_method === 'cash' ? 'success' : 'primary' }}">
                                                                    {{ ucfirst($sale->payment_method ?? 'N/A') }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span
                                                                    class="badge bg-{{ $sale->status === 'completed' ? 'success' : 'warning' }}">
                                                                    {{ ucfirst($sale->status ?? 'pending') }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('sales.show', $sale->id) }}"
                                                                    class="btn btn-sm btn-outline-primary"
                                                                    title="View Sale Details">
                                                                    <i class="fas fa-eye"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center py-4">
                                                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                                                                <p class="text-muted">No sales records found for
                                                                    {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}
                                                                </p>
                                                                <a href="{{ route('reports.sales.daily') }}"
                                                                    class="btn btn-primary">
                                                                    View Today's Sales
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Comparison Section -->
                                        @if ($compareDate && $dailySales->count() > 0)
                                            <div class="row mt-4">
                                                <div class="col-md-12">
                                                    <div class="card border-info">
                                                        <div class="card-header bg-info text-white">
                                                            <h6 class="mb-0">
                                                                <i class="fas fa-chart-line me-1"></i>
                                                                Comparison with
                                                                {{ \Carbon\Carbon::parse($compareDate)->format('M d, Y') }}
                                                            </h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row text-center">
                                                                <div class="col-md-3">
                                                                    <h5
                                                                        class="{{ $summary['comparison']['total_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                                        <i
                                                                            class="fas fa-arrow-{{ $summary['comparison']['total_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                                        {{ number_format(abs($summary['comparison']['total_change']), 1) }}%
                                                                    </h5>
                                                                    <small>Sales Change</small>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <h5
                                                                        class="{{ $summary['comparison']['orders_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                                        <i
                                                                            class="fas fa-arrow-{{ $summary['comparison']['orders_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                                        {{ number_format(abs($summary['comparison']['orders_change']), 1) }}%
                                                                    </h5>
                                                                    <small>Orders Change</small>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <h5
                                                                        class="{{ $summary['comparison']['average_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                                        <i
                                                                            class="fas fa-arrow-{{ $summary['comparison']['average_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                                        {{ number_format(abs($summary['comparison']['average_change']), 1) }}%
                                                                    </h5>
                                                                    <small>Avg Order Change</small>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <h5
                                                                        class="{{ $summary['comparison']['products_change'] >= 0 ? 'text-success' : 'text-danger' }}">
                                                                        <i
                                                                            class="fas fa-arrow-{{ $summary['comparison']['products_change'] >= 0 ? 'up' : 'down' }} me-1"></i>
                                                                        {{ number_format(abs($summary['comparison']['products_change']), 1) }}%
                                                                    </h5>
                                                                    <small>Products Change</small>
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
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize hourly chart with dynamic data
            @if (count($hourlyData) > 0)
                const ctx = document.getElementById('hourlyChart').getContext('2d');

                // Prepare hourly data
                const hours = Array.from({
                    length: 24
                }, (_, i) => {
                    return i + 'AM';
                });

                const hourlySales = Array.from({
                    length: 24
                }, (_, i) => {
                    return {{ $hourlyData }}[i] ? {{ $hourlyData }}[i].total_sales : 0;
                });

                const hourlyChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: [
                            '12AM', '1AM', '2AM', '3AM', '4AM', '5AM', '6AM', '7AM', '8AM', '9AM',
                            '10AM', '11AM',
                            '12PM', '1PM', '2PM', '3PM', '4PM', '5PM', '6PM', '7PM', '8PM', '9PM',
                            '10PM', '11PM'
                        ],
                        datasets: [{
                            label: 'Sales Amount',
                            data: hourlySales,
                            backgroundColor: 'rgba(54, 162, 235, 0.8)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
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
                                text: 'Sales by Hour - {{ \Carbon\Carbon::parse($selectedDate)->format('M d, Y') }}'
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
                                title: {
                                    display: true,
                                    text: 'Sales Amount (₹)'
                                },
                                ticks: {
                                    callback: function(value) {
                                        return '₹' + value.toLocaleString();
                                    }
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Hour of Day'
                                }
                            }
                        }
                    }
                });
            @endif

            // Auto-submit form when dates change
            document.getElementById('selected_date').addEventListener('change', function() {
                document.getElementById('dailySalesForm').submit();
            });

            document.getElementById('compare_date').addEventListener('change', function() {
                // Optional: Auto-submit when compare date changes
                // document.getElementById('dailySalesForm').submit();
            });

            // Add loading state to form submission
            document.getElementById('dailySalesForm').addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Loading...';
                submitBtn.disabled = true;
            });

            // Export functionality with current date
            document.querySelector('a[href*="export.csv"]').addEventListener('click', function(e) {
                const selectedDate = document.getElementById('selected_date').value;
                const compareDate = document.getElementById('compare_date').value;

                let exportUrl = this.href;
                if (exportUrl.includes('?')) {
                    exportUrl += '&';
                } else {
                    exportUrl += '?';
                }

                exportUrl += 'selected_date=' + selectedDate;
                if (compareDate) {
                    exportUrl += '&compare_date=' + compareDate;
                }

                this.href = exportUrl;
            });

            // Quick date selectors
            function setDate(daysAgo) {
                const date = new Date();
                date.setDate(date.getDate() - daysAgo);
                document.getElementById('selected_date').value = date.toISOString().split('T')[0];
                document.getElementById('dailySalesForm').submit();
            }

            // Add quick date buttons if needed
            const dateSelector = document.getElementById('selected_date');
            if (dateSelector.parentNode) {
                const quickDateDiv = document.createElement('div');
                quickDateDiv.className = 'mt-2';
                quickDateDiv.innerHTML = `
                    <small class="text-muted">Quick select: </small>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setDate(1)">Yesterday</button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setDate(7)">Last Week</button>
                `;
                dateSelector.parentNode.appendChild(quickDateDiv);
            }
        });

        // Global function for quick date selection
        function setDate(daysAgo) {
            const date = new Date();
            date.setDate(date.getDate() - daysAgo);
            document.getElementById('selected_date').value = date.toISOString().split('T')[0];
            document.getElementById('dailySalesForm').submit();
        }
    </script>

    <style>
        .card {
            transition: transform 0.2s ease-in-out;
        }

        .card:hover {
            transform: translateY(-2px);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.05);
        }

        .badge {
            font-size: 0.75em;
        }
    </style>
@endsection
