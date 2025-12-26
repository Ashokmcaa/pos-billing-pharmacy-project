@extends('layouts.app')

@section('title', $product->name . ' - Product Details')

@section('content')
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Product Details</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                            </ol>
                        </nav>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Products
                        </a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit Product
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Product Information -->
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle"></i> Product Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- Product Image -->
                            <div class="col-md-4 text-center mb-4">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                        class="img-fluid rounded shadow" style="max-height: 300px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 200px; height: 200px;">
                                        <i class="fas fa-box fa-4x text-secondary"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Product Details -->
                            <div class="col-md-8">
                                <dl class="row">
                                    <dt class="col-sm-3">Product Name:</dt>
                                    <dd class="col-sm-9">
                                        <h4 class="mb-1">{{ $product->name }}</h4>
                                        @if ($product->sku)
                                            <small class="text-muted">SKU: {{ $product->sku }}</small>
                                        @endif
                                    </dd>

                                    <dt class="col-sm-3">Description:</dt>
                                    <dd class="col-sm-9">
                                        <p class="mb-0">{{ $product->description ?? 'No description provided' }}</p>
                                    </dd>

                                    <dt class="col-sm-3">Category:</dt>
                                    <dd class="col-sm-9">
                                        @if ($product->category)
                                            <span class="badge bg-light text-dark">
                                                {{ $product->category->name }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </dd>

                                    <dt class="col-sm-3">Brand:</dt>
                                    <dd class="col-sm-9">
                                        @if ($product->brand)
                                            <span class="text-muted">{{ $product->brand->name }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </dd>

                                    <dt class="col-sm-3">Status:</dt>
                                    <dd class="col-sm-9">
                                        <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </dd>

                                    <dt class="col-sm-3">Created:</dt>
                                    <dd class="col-sm-9">
                                        {{ $product->created_at->format('M j, Y') }}
                                        <small class="text-muted">({{ $product->created_at->diffForHumans() }})</small>
                                    </dd>

                                    <dt class="col-sm-3">Last Updated:</dt>
                                    <dd class="col-sm-9">
                                        {{ $product->updated_at->format('M j, Y g:i A') }}
                                    </dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing & Stock Information -->
            <div class="col-lg-4">
                <!-- Pricing Card -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-tag"></i> Pricing Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="text-primary">
                                    <i class="fas fa-money-bill-wave fa-2x"></i>
                                </div>
                                <h4 class="mt-2 text-success">₹{{ number_format($product->price, 2) }}</h4>
                                <small class="text-muted">Selling Price</small>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="text-info">
                                    <i class="fas fa-receipt fa-2x"></i>
                                </div>
                                <h4 class="mt-2 text-info">
                                    @if ($product->cost_price)
                                        ₹{{ number_format($product->cost_price, 2) }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </h4>
                                <small class="text-muted">Cost Price</small>
                            </div>
                        </div>

                        @if ($product->cost_price && $product->cost_price > 0)
                            <div class="mt-3 p-3 bg-light rounded">
                                <div class="d-flex justify-content-between">
                                    <span>Profit Margin:</span>
                                    <strong class="text-success">
                                        ₹{{ number_format($product->price - $product->cost_price, 2) }}
                                    </strong>
                                </div>
                                <div class="d-flex justify-content-between mt-1">
                                    <span>Margin Percentage:</span>
                                    <strong class="text-success">
                                        {{ number_format((($product->price - $product->cost_price) / $product->cost_price) * 100, 2) }}%
                                    </strong>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Stock Information -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-boxes"></i> Stock Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div
                                    class="text-{{ $product->current_stock <= 0 ? 'danger' : ($product->current_stock <= $product->min_stock ? 'warning' : 'success') }}">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                                <h3
                                    class="mt-2 text-{{ $product->current_stock <= 0 ? 'danger' : ($product->current_stock <= $product->min_stock ? 'warning' : 'success') }}">
                                    {{ $product->current_stock }}
                                </h3>
                                <small class="text-muted">Current Stock</small>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="text-warning">
                                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                                </div>
                                <h3 class="mt-2 text-warning">{{ $product->min_stock }}</h3>
                                <small class="text-muted">Minimum Stock</small>
                            </div>
                        </div>

                        <!-- Stock Progress Bar -->
                        <div class="mt-3">
                            <label class="form-label">Stock Level</label>
                            @php
                                $maxStock = max($product->current_stock, $product->min_stock * 2, 10);
                                $percentage = ($product->current_stock / $maxStock) * 100;
                                $progressClass =
                                    $product->current_stock <= 0
                                        ? 'bg-danger'
                                        : ($product->current_stock <= $product->min_stock
                                            ? 'bg-warning'
                                            : 'bg-success');
                                $stockStatus =
                                    $product->current_stock <= 0
                                        ? 'Out of Stock'
                                        : ($product->current_stock <= $product->min_stock
                                            ? 'Low Stock'
                                            : 'In Stock');
                                $statusClass =
                                    $product->current_stock <= 0
                                        ? 'text-danger'
                                        : ($product->current_stock <= $product->min_stock
                                            ? 'text-warning'
                                            : 'text-success');
                            @endphp

                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar {{ $progressClass }} progress-bar-striped"
                                    style="width: {{ $percentage }}%">
                                    {{ $product->current_stock }}
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">0</small>
                                <small class="{{ $statusClass }}"><strong>{{ $stockStatus }}</strong></small>
                                <small class="text-muted">{{ $maxStock }}</small>
                            </div>
                        </div>

                        <!-- Stock Alerts -->
                        @if ($product->current_stock <= 0)
                            <div class="alert alert-danger mt-3 mb-0">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Out of Stock!</strong> This product needs to be restocked.
                            </div>
                        @elseif($product->current_stock <= $product->min_stock)
                            <div class="alert alert-warning mt-3 mb-0">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Low Stock Alert!</strong> Only {{ $product->current_stock }} items left.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Edit Product
                            </a>
                            <a href="{{ route('products.create') }}" class="btn btn-outline-primary">
                                <i class="fas fa-plus"></i> Add New Product
                            </a>

                            @can('delete', $product)
                                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                    <i class="fas fa-trash"></i> Delete Product
                                </button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Additional Information Section -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">Additional Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Product Timeline</h6>
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <i class="fas fa-calendar-plus text-primary me-2"></i>
                                        <strong>Created:</strong> {{ $product->created_at->format('F j, Y g:i A') }}
                                    </li>
                                    <li class="mb-2">
                                        <i class="fas fa-calendar-check text-success me-2"></i>
                                        <strong>Last Updated:</strong> {{ $product->updated_at->format('F j, Y g:i A') }}
                                    </li>
                                    <li>
                                        <i class="fas fa-clock text-info me-2"></i>
                                        <strong>Last Viewed:</strong> {{ now()->format('F j, Y g:i A') }}
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Inventory Status</h6>
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        Stock Availability
                                        <span class="badge bg-{{ $product->current_stock > 0 ? 'success' : 'danger' }}">
                                            {{ $product->current_stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                        </span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        Stock Level
                                        <span
                                            class="badge bg-{{ $product->current_stock <= 0 ? 'danger' : ($product->current_stock <= $product->min_stock ? 'warning' : 'success') }}">
                                            {{ $stockStatus }}
                                        </span>
                                    </div>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        Product Status
                                        <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete the product <strong>"{{ $product->name }}"</strong>?
                    This action cannot be undone.

                    @if ($product->current_stock > 0)
                        <div class="alert alert-warning mt-3">
                            <i class="fas fa-exclamation-triangle"></i>
                            <strong>Warning:</strong> This product has {{ $product->current_stock }} items in stock.
                            Deleting it will remove all stock information.
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Product</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border: none;
            border-radius: 10px;
        }

        .card-header {
            border-radius: 10px 10px 0 0 !important;
        }

        .progress {
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        dt {
            font-weight: 600;
            color: #495057;
        }

        dd {
            color: #6c757d;
        }
    </style>
@endpush
