@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Category Details</h4>
                        <div>
                            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-list"></i> All Categories
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-4">
                                    <h5 class="text-primary">{{ $category->name }}</h5>
                                    <p class="text-muted mb-0">
                                        {{ $category->description ?: 'No description provided.' }}
                                    </p>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Statistics</h6>
                                                <div class="mb-2">
                                                    <span class="text-muted">Total Products:</span>
                                                    <span
                                                        class="badge bg-primary fs-6">{{ $category->products()->count() }}</span>
                                                </div>
                                                <div class="mb-2">
                                                    <span class="text-muted">Status:</span>
                                                    <span class="badge bg-success">Active</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Timeline</h6>
                                                <div class="mb-2">
                                                    <small class="text-muted">Created:</small><br>
                                                    <strong>{{ $category->created_at->format('M d, Y \a\t H:i') }}</strong>
                                                </div>
                                                <div>
                                                    <small class="text-muted">Last Updated:</small><br>
                                                    <strong>{{ $category->updated_at->format('M d, Y \a\t H:i') }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Quick Actions</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <a href="{{ route('categories.edit', $category->id) }}"
                                                class="btn btn-outline-warning btn-sm text-start">
                                                <i class="fas fa-edit me-2"></i>Edit Category
                                            </a>
                                            @if ($category->products()->count() === 0)
                                                <button type="button" class="btn btn-outline-danger btn-sm text-start"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal">
                                                    <i class="fas fa-trash me-2"></i>Delete Category
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-danger btn-sm text-start"
                                                    disabled title="Cannot delete category with products">
                                                    <i class="fas fa-trash me-2"></i>Delete Category
                                                </button>
                                                <small class="text-muted">Remove all products first</small>
                                            @endif
                                            <a href="{{ route('categories.create') }}"
                                                class="btn btn-outline-primary btn-sm text-start">
                                                <i class="fas fa-plus me-2"></i>Create New Category
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Products Section -->
                        @if ($category->products()->count() > 0)
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="mb-0">Products in this Category</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th>Product Name</th>
                                                            <th>Price</th>
                                                            <th>Status</th>
                                                            <th>Created</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($category->products as $product)
                                                            <tr>
                                                                <td>{{ $product->name }}</td>
                                                                <td>${{ number_format($product->price, 2) }}</td>
                                                                <td>
                                                                    <span
                                                                        class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                                                        {{ $product->is_active ? 'Active' : 'Inactive' }}
                                                                    </span>
                                                                </td>
                                                                <td>{{ $product->created_at->format('M d, Y') }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="alert alert-info">
                                        <h6 class="alert-heading">No Products Found</h6>
                                        <p class="mb-0">This category doesn't have any products yet.</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    @if ($category->products()->count() === 0)
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete the category "<strong>{{ $category->name }}</strong>"?</p>
                        <p class="text-danger"><strong>Warning:</strong> This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Category
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
