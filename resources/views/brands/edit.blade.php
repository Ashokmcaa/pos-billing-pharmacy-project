@extends('layouts.app')

@section('title', 'Edit Brand - ' . $brand->name)

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-edit text-warning"></i> Edit Brand: {{ $brand->name }}
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('brands.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Brands
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('brands.update', $brand) }}" method="POST" id="brandForm">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="name" class="form-label required">Brand Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name', $brand->name) }}"
                                            placeholder="Enter brand name" required autofocus>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @else
                                            <div class="form-text">Enter a unique brand name.</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                            rows="4" placeholder="Enter brand description (optional)">{{ old('description', $brand->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @else
                                            <div class="form-text">Optional brand description.</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                                                value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Active Brand
                                            </label>
                                        </div>
                                        <div class="form-text">
                                            Inactive brands won't be available for selection in products.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between">
                                        <a href="{{ route('brands.index') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                        <div>
                                            <a href="{{ route('brands.show', $brand) }}" class="btn btn-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Update Brand
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Brand Info Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle text-info"></i> Brand Details
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="brand-info">
                            <h6>Current Information</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge badge-{{ $brand->is_active ? 'success' : 'danger' }}">
                                            {{ $brand->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    {{-- <td>{{ $brand->created_at->format('M d, Y') }}</td> --}}
                                    <td>{{ $brand->created_at?->format('M d, Y') ?? 'N/A' }}</td>

                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    {{-- <td>{{ $brand->updated_at->format('M d, Y') ?? 'N/A' }}</td> --}}
                                    <td>{{ $brand->updated_at?->format('M d, Y') ?? 'N/A' }}</td>

                                </tr>
                            </table>
                        </div>

                        <div class="mt-3">
                            <h6>Quick Actions</h6>
                            <div class="d-grid gap-2">
                                <a href="{{ route('brands.show', $brand) }}" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye"></i> View Brand Details
                                </a>
                                <form action="{{ route('brands.destroy', $brand) }}" method="POST" class="d-grid">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                        onclick="return confirm('Are you sure you want to delete this brand? This action cannot be undone.')">
                                        <i class="fas fa-trash"></i> Delete Brand
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .required::after {
            content: " *";
            color: #dc3545;
        }

        .brand-info table td {
            padding: 0.25rem 0;
        }

        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }
    </style>
@endsection
