@extends('layouts.app')

@section('title', 'Add New Brand')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-plus-circle text-primary"></i> Add New Brand
                        </h3>
                        <div class="card-tools">
                            <a href="{{ route('brands.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Brands
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('brands.store') }}" method="POST" id="brandForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="name" class="form-label required">Brand Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name') }}"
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
                                            rows="4" placeholder="Enter brand description (optional)">{{ old('description') }}</textarea>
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
                                                value="1" {{ old('is_active', true) ? 'checked' : '' }}>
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
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Create Brand
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Help Card -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle text-info"></i> Brand Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <h6>About Brands</h6>
                        <p class="small text-muted">
                            Brands help organize your products and make it easier for customers to find what they're looking
                            for.
                        </p>

                        <h6>Best Practices</h6>
                        <ul class="small text-muted">
                            <li>Use consistent naming conventions</li>
                            <li>Keep brand names short and memorable</li>
                            <li>Add descriptions for better organization</li>
                            <li>Deactivate brands you no longer use</li>
                        </ul>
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

        .form-check-input:checked {
            background-color: #198754;
            border-color: #198754;
        }

        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
    </style>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const brandForm = document.getElementById('brandForm');
            const brandName = document.getElementById('name');

            // Focus on brand name field
            if (brandName) {
                brandName.focus();
            }

            // Form validation
            brandForm.addEventListener('submit', function(e) {
                const nameValue = brandName.value.trim();

                if (!nameValue) {
                    e.preventDefault();
                    brandName.focus();
                    showError('Brand name is required.');
                    return;
                }

                if (nameValue.length > 255) {
                    e.preventDefault();
                    brandName.focus();
                    showError('Brand name must not exceed 255 characters.');
                    return;
                }
            });

            function showError(message) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: message,
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    </script>
@endsection
