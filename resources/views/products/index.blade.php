@extends('layouts.app')

@section('title', 'Products Management')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Products Management</h1>
                        <p class="text-muted mb-0">Manage your product inventory and listings</p>
                    </div>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Add New Product
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Search and Filter Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('products.index') }}" method="GET" id="searchForm">
                    <div class="row g-3">
                        <!-- Search Input -->
                        <div class="col-md-3">
                            <label for="search" class="form-label">Search Products</label>
                            <div class="input-group">
                                <input type="text" name="search" id="search" class="form-control"
                                    placeholder="Name, SKU, description..." value="{{ request('search') }}">
                                <button type="button" class="btn btn-outline-secondary" onclick="clearSearch()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Category Filter -->
                        <div class="col-md-2">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-select">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Brand Filter -->
                        <div class="col-md-2">
                            <label for="brand_id" class="form-label">Brand</label>
                            <select name="brand_id" id="brand_id" class="form-select">
                                <option value="">All Brands</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand->id }}"
                                        {{ request('brand_id') == $brand->id ? 'selected' : '' }}>
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status Filter -->
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active
                                </option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive
                                </option>
                            </select>
                        </div>

                        <!-- Stock Filter -->
                        <div class="col-md-2">
                            <label for="stock_filter" class="form-label">Stock Level</label>
                            <select name="stock_filter" id="stock_filter" class="form-select">
                                <option value="">All Stock</option>
                                <option value="low_stock" {{ request('stock_filter') == 'low_stock' ? 'selected' : '' }}>
                                    Low Stock</option>
                                <option value="out_of_stock"
                                    {{ request('stock_filter') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                <option value="in_stock" {{ request('stock_filter') == 'in_stock' ? 'selected' : '' }}>In
                                    Stock</option>
                            </select>
                        </div>

                        <!-- Actions -->
                        <div class="col-md-1">
                            <label class="form-label d-block">&nbsp;</label>
                            <div class="btn-group w-100">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary" title="Reset">
                                    <i class="fas fa-redo"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-2 col-md-4">
                <div class="card bg-primary text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Total Products</div>
                                <div class="h5 mb-0">{{ $stats['total_products'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-boxes fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="card bg-success text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Active Products</div>
                                <div class="h5 mb-0">{{ $stats['active_products'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="card bg-warning text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Low Stock</div>
                                <div class="h5 mb-0">{{ $stats['low_stock'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-exclamation-triangle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="card bg-danger text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Out of Stock</div>
                                <div class="h5 mb-0">{{ $stats['out_of_stock'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="card bg-info text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-xs font-weight-bold text-uppercase mb-1">Total Value</div>
                                <div class="h5 mb-0">₹{{ number_format($stats['total_value']) }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-rupee-sign fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="card bg-dark text-white mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <div class="text-xs font-weight-bold text-uppercase mb-1">This Month</div>
                                <div class="h5 mb-0">{{ $stats['new_this_month'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar-plus fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Products List</h5>
                    <div class="d-flex align-items-center">
                        <span class="text-muted me-3">
                            Showing {{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }} of
                            {{ $products->total() }} products
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                @if ($products->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Product</th>
                                    <th>SKU</th>
                                    <th>Category</th>
                                    <th>Brand</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th>Min Stock</th>
                                    <th>Status</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr
                                        class="{{ $product->stock <= 0 ? 'table-danger' : ($product->stock <= $product->min_stock ? 'table-warning' : '') }}">
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    @if ($product->image)
                                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                            alt="{{ $product->name }}" class="rounded" width="40"
                                                            height="40" style="object-fit: cover;">
                                                    @else
                                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                                            style="width: 40px; height: 40px;">
                                                            <i class="fas fa-box text-white"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ Str::limit($product->name, 30) }}</h6>
                                                    <small
                                                        class="text-muted">{{ Str::limit($product->description, 40) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <code>{{ $product->sku ?? 'N/A' }}</code>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ $product->category->name ?? '-' }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">{{ $product->brand->name ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <strong>₹{{ number_format($product->mrp, 2) }}</strong>
                                            @if ($product->cost_price)
                                                <br><small class="text-muted">Cost:
                                                    ₹{{ number_format($product->cost_price, 2) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                    @php
                                                        $maxStock = max($product->stock, $product->min_stock * 2, 10);
                                                        $percentage = ($product->stock / $maxStock) * 100;
                                                        $progressClass =
                                                            $product->stock <= 0
                                                                ? 'bg-danger'
                                                                : ($product->stock <= $product->min_stock
                                                                    ? 'bg-warning'
                                                                    : 'bg-success');
                                                    @endphp
                                                    <div class="progress-bar {{ $progressClass }}"
                                                        style="width: {{ $percentage }}%"></div>
                                                </div>
                                                <span
                                                    class="badge bg-{{ $product->stock <= 0 ? 'danger' : ($product->stock <= $product->min_stock ? 'warning' : 'success') }}">
                                                    {{ $product->stock }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">{{ $product->min_stock }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('products.show', $product->id) }}"
                                                    class="btn btn-outline-primary" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('products.edit', $product->id) }}"
                                                    class="btn btn-outline-secondary" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-outline-danger" title="Delete"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $product->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <!-- Delete Modal -->
                                            <div class="modal fade" id="deleteModal{{ $product->id }}" tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Confirm Delete</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            Are you sure you want to delete
                                                            <strong>{{ $product->name }}</strong>?
                                                            This action cannot be undone.
                                                            @if ($product->stock > 0)
                                                                <div class="alert alert-warning mt-2">
                                                                    <i class="fas fa-exclamation-triangle"></i>
                                                                    This product still has {{ $product->stock }} items in
                                                                    stock.
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <form action="{{ route('products.destroy', $product->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">Delete
                                                                    Product</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-box-open fa-4x text-muted"></i>
                        </div>
                        <h4 class="text-muted">No products found</h4>
                        <p class="text-muted mb-4">
                            @if (request()->anyFilled(['search', 'category_id', 'brand_id', 'status']))
                                Try adjusting your search filters or
                                <a href="{{ route('products.index') }}">clear all filters</a>
                            @else
                                Get started by adding your first product
                            @endif
                        </p>
                        <a href="{{ route('products.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Product
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if ($products->count() > 0)
                <div class="card-footer bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
                            {{ $products->total() }} entries
                        </div>
                        <div>
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            @endif


        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Clear search
        function clearSearch() {
            document.getElementById('search').value = '';
            document.getElementById('searchForm').submit();
        }

        // Auto-submit form when filters change
        ['status', 'category_id', 'brand_id', 'stock_filter'].forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('change', function() {
                    document.getElementById('searchForm').submit();
                });
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        .avatar img {
            object-fit: cover;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            color: #6c757d;
        }

        .card-header {
            border-bottom: 1px solid #e3e6f0;
        }

        .btn-group-sm>.btn {
            padding: 0.25rem 0.5rem;
        }

        .progress {
            min-width: 60px;
        }

        .table-danger {
            background-color: rgba(220, 53, 69, 0.05);
        }

        .table-warning {
            background-color: rgba(255, 193, 7, 0.05);
        }
    </style>
@endpush
