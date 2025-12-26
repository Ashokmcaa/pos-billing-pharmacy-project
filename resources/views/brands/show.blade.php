@extends('layouts.app')

@section('title', $brand->name . ' - Brand Details')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-tag text-primary"></i> {{ $brand->name }}
                        </h3>
                        <div class="btn-group">
                            <a href="{{ route('brands.edit', $brand) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('brands.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="brand-basic-info">
                                    <h5 class="border-bottom pb-2">Basic Information</h5>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="30%"><strong>Brand Name:</strong></td>
                                            <td>{{ $brand->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge badge-{{ $brand->is_active ? 'success' : 'danger' }}">
                                                    {{ $brand->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Created Date:</strong></td>
                                            {{-- <td>{{ $brand->created_at->format('F d, Y \a\t h:i A') }}</td> --}}
                                            <td>
                                                {{ $brand->created_at ? $brand->created_at->format('F d, Y \a\t h:i A') : 'N/A' }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Last Updated:</strong></td>
                                            {{-- <td>{{ $brand->updated_at->format('F d, Y \a\t h:i A') }}</td> --}}
                                            <td>{{ optional($brand->updated_at)->format('F d, Y \a\t h:i A') }}</td>

                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="brand-description">
                                    <h5 class="border-bottom pb-2">Description</h5>
                                    @if ($brand->description)
                                        <div class="description-content p-3 bg-light rounded">
                                            {{ $brand->description }}
                                        </div>
                                    @else
                                        <div class="text-center text-muted py-4">
                                            <i class="fas fa-info-circle fa-2x mb-2"></i>
                                            <p>No description provided for this brand.</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Additional Information Section -->
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="brand-meta-info">
                                    <h5 class="border-bottom pb-2">Additional Information</h5>
                                    <div class="row text-center">
                                        <div class="col-md-3">
                                            <div class="stat-card">
                                                <div class="stat-value text-primary">{{-- $productCount --}}0</div>
                                                <div class="stat-label">Total Products</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-card">
                                                <div class="stat-value text-success">{{-- $activeProducts --}}0</div>
                                                <div class="stat-label">Active Products</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-card">
                                                <div class="stat-value text-info">{{-- $categories --}}0</div>
                                                <div class="stat-label">Categories</div>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="stat-card">
                                                <div class="stat-value text-warning">{{-- $inventory --}}0</div>
                                                <div class="stat-label">In Stock</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Brand ID: <strong>#{{ $brand->id }}</strong>
                            </small>
                            <div class="action-buttons">
                                <a href="{{ route('brands.edit', $brand) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit Brand
                                </a>
                                <form action="{{ route('brands.destroy', $brand) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this brand? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i> Delete Brand
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Actions Card -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-bolt text-warning"></i> Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('brands.edit', $brand) }}" class="btn btn-primary">
                                <i class="fas fa-edit"></i> Edit This Brand
                            </a>
                            <a href="{{ route('brands.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle"></i> Add New Brand
                            </a>
                            <a href="{{ route('brands.index') }}" class="btn btn-info">
                                <i class="fas fa-list"></i> View All Brands
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Status Card -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-bar text-info"></i> Brand Status
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="status-indicator">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span>Current Status:</span>
                                <span class="badge badge-{{ $brand->is_active ? 'success' : 'danger' }} fs-6">
                                    {{ $brand->is_active ? 'ACTIVE' : 'INACTIVE' }}
                                </span>
                            </div>

                            @if ($brand->is_active)
                                <div class="alert alert-success small">
                                    <i class="fas fa-check-circle"></i> This brand is active and available for product
                                    assignments.
                                </div>
                            @else
                                <div class="alert alert-warning small">
                                    <i class="fas fa-exclamation-triangle"></i> This brand is inactive and won't be
                                    available for new products.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .brand-basic-info table td {
            padding: 0.5rem 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .description-content {
            line-height: 1.6;
            white-space: pre-line;
        }

        .stat-card {
            padding: 1rem;
            border: 1px solid #e9ecef;
            border-radius: 0.375rem;
            background: #f8f9fa;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge {
            font-size: 0.75em;
        }

        .action-buttons .btn {
            margin-left: 0.25rem;
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add any interactive functionality here
            console.log('Brand details page loaded');
        });
    </script>
@endsection
