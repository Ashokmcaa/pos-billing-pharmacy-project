<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #ff8080, #ff4d4d);
        --secondary-gradient: linear-gradient(135deg, #ff9966, #ff5e62);
        --tertiary-gradient: linear-gradient(135deg, #36d1dc, #5b86e5);
        --quaternary-gradient: linear-gradient(135deg, #a8ff78, #78ffd6);
    }

    body {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dashboard-header {
        background: var(--primary-gradient);
        color: white;
        padding: 1.5rem 0;
        margin-bottom: 2rem;
        border-radius: 0 0 15px 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .metric-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .metric-card-1 {
        background: var(--primary-gradient);
        color: white;
    }

    .metric-card-2 {
        background: var(--secondary-gradient);
        color: white;
    }

    .metric-card-3 {
        background: var(--tertiary-gradient);
        color: white;
    }

    .metric-card-4 {
        background: var(--quaternary-gradient);
        color: #333;
    }

    .section-title {
        color: #333;
        font-weight: 600;
        margin-bottom: 1.2rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #ff8080;
    }

    .table-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .table thead th {
        background-color: #ff8080;
        color: white;
        border: none;
    }

    .list-group-item {
        border: none;
        border-bottom: 1px solid #eee;
        padding: 1rem 1.25rem;
    }

    .list-group-item:last-child {
        border-bottom: none;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
    }

    .chart-container {
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
</style>
</head>

@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Metrics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-md-3">
                <div class="metric-card metric-card-1 p-4">
                    <div class="h6">Today's Sales</div>
                    <div class="fs-3 fw-bold">₹ {{ number_format($metrics['today']['total_sales']) }}</div>
                    <small>{{ $metrics['today']['invoices'] }} invoices</small>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="metric-card metric-card-2 p-4">
                    <div class="h6">Month Sales</div>
                    <div class="fs-3 fw-bold">₹ {{ number_format($metrics['month']['total_sales'], 2) }}</div>
                    <small>{{ $metrics['month']['invoices'] }} invoices</small>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="metric-card metric-card-3 p-4">
                    <div class="h6">Products</div>
                    <div class="fs-3 fw-bold">{{ $metrics['total_products'] }}</div>
                    <small>Total products</small>
                </div>
            </div>

            <div class="col-sm-6 col-md-3">
                <div class="metric-card metric-card-4 p-4">
                    <div class="h6">Batches</div>
                    <div class="fs-3 fw-bold">{{ $metrics['total_batches'] }}</div>
                    <small>Total batches</small>
                </div>
            </div>
        </div>

        <!-- Charts Section -->


        <!-- Low Stock & Expiring Batches -->
        <div class="row">
            <div class="col-md-6">
                <div class="table-container">
                    <h5 class="section-title">Low Stock Products</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Stock</th>
                                {{-- <th>Available</th> --}}
                                <th>Available Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($metrics['low_stock_products'] as $p)
                                <tr>
                                    <td>{{ $p->name }}</td>
                                    {{-- <td>{{ $p->min_stock ?? 0 }}</td> --}}
                                    <td>{{ $p->stock ?? 0 }}</td>
                                    {{-- <td>{{ $p->available_stock }}</td> --}}
                                    <td>{{ $p->selling_price }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">No low stock products</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <div class="table-container">
                    <h5 class="section-title">Expiring Batches (Next 90 Days)</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Batch</th>
                                <th>Expiry</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($metrics['expiring_batches'] as $b)
                                <tr>
                                    <td>{{ optional($b->product)->name ?? 'Unknown' }}</td>
                                    <td>{{ $b->batch_no }}</td>
                                    <td>{{ \Carbon\Carbon::parse($b->expiry_date)->toDateString() }}</td>
                                    <td>{{ $b->quantity }}</td>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4">No expiring batches</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Selling & Recent Sales -->
        <div class="row">
            <div class="col-md-6">
                <div class="table-container">
                    <h5 class="section-title">Top Selling Products (30 Days)</h5>
                    <ul class="list-group">
                        {{-- <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>Vitamin D3 Capsules</span>
                        <span class="badge bg-primary rounded-pill">245</span>
                    </li> --}}
                        @forelse($metrics['top_products'] as $tp)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $tp['name'] }}</span>
                                <span class="badge bg-primary rounded-pill">{{ $tp['qty_sold'] }}</span>
                            </li>
                        @empty
                            <li class="list-group-item">No data</li>
                        @endforelse


                    </ul>
                </div>
            </div>

            <div class="col-md-6">
                <div class="table-container">
                    <h5 class="section-title">Recent Sales</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice</th>
                                <th>Amount</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($metrics['recent_sales'] as $s)
                                <tr>
                                    <td><a href="{{ route('sales.show', $s->id) }}">{{ $s->invoice_no ?? $s->id }}</a>
                                    </td>
                                    <td>₹ {{ number_format($s->total_amount, 2) }}</td>
                                    <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov'],
            datasets: [{
                label: 'Monthly Sales (₹)',
                data: [125000, 132000, 141000, 148000, 156000, 162000, 174000, 182000, 175000, 189000,
                    185750
                ],
                borderColor: '#ff8080',
                backgroundColor: 'rgba(255, 128, 128, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    ticks: {
                        callback: function(value) {
                            return '₹ ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Category Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: ['Medicines', 'Personal Care', 'Medical Devices', 'Supplements', 'First Aid'],
            datasets: [{
                data: [35, 20, 15, 25, 5],
                backgroundColor: [
                    '#ff8080',
                    '#ff9966',
                    '#36d1dc',
                    '#a8ff78',
                    '#5b86e5'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'right',
                }
            }
        }
    });
</script>
