@extends('layouts.app')

@section('title', 'Brands Management')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Brands</h3>
                        <a href="{{ route('brands.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus-circle"></i> Add New Brand
                        </a>
                    </div>

                    <div class="card-body">
                        @if ($brands->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="25%">Brand Name</th>
                                            <th width="40%">Description</th>
                                            <th width="10%">Status</th>
                                            <th width="20%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($brands as $brand)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="brand-icon me-2">
                                                            <i class="fas fa-tag text-primary"></i>
                                                        </div>
                                                        <strong>{{ $brand->name }}</strong>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if ($brand->description)
                                                        {{ Str::limit($brand->description, 80) }}
                                                    @else
                                                        <span class="text-muted">No description</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge badge-{{ $brand->is_active ? 'success' : 'danger' }}">
                                                        {{ $brand->is_active ? 'Active' : 'Inactive' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('brands.show', $brand) }}"
                                                            class="btn btn-info btn-sm" title="View Details">view
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                        <a href="{{ route('brands.edit', $brand) }}"
                                                            class="btn btn-warning btn-sm" title="Edit Brand">Edit
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <form action="{{ route('brands.destroy', $brand) }}" method="POST"
                                                            class="d-inline"
                                                            onsubmit="return confirm('Are you sure you want to delete this brand?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger btn-sm"
                                                                title="Delete Brand">Delete
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <div class="empty-state">
                                    <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                                    <h4>No Brands Found</h4>
                                    <p class="text-muted">You haven't added any brands yet. Get started by adding your first
                                        brand.</p>
                                    <a href="{{ route('brands.create') }}" class="btn btn-primary mt-3">
                                        <i class="fas fa-plus-circle"></i> Add Your First Brand
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                    @if ($brands->count() > 0)
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    Showing <strong>{{ $brands->count() }}</strong> brand(s)
                                </div>
                                <div class="brand-stats">
                                    <small class="text-muted">
                                        Active: <strong>{{ $brands->where('is_active', true)->count() }}</strong> |
                                        Inactive: <strong>{{ $brands->where('is_active', false)->count() }}</strong>
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .brand-icon {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .table th {
            border-top: none;
            font-weight: 600;
        }

        .empty-state {
            padding: 2rem;
        }

        .btn-group .btn {
            margin-right: 2px;
        }
    </style>
@endsection

@section('scripts')
    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif
@endsection
