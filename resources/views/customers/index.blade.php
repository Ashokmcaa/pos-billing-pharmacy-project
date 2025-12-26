@extends('layouts.app')

@section('title', 'Customers')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Customers</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Customer Management</h4>
                </div>
            </div>
        </div>

        <div class="row mb-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="header-title">All Customers</h4>
                                <p class="text-muted">Manage your customer database</p>
                            </div>
                            <div class="col-md-6 text-end">
                                <a href="{{ route('customers.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-1"></i> Add New Customer
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <!-- Search and Filter -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <form action="{{ route('customers.search') }}" method="GET" class="search-form">
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="search"
                                            placeholder="Search customers..." value="{{ request('search') }}">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="bi bi-search"></i>
                                        </button>
                                        @if (request('search'))
                                            <a href="{{ route('customers.index') }}" class="btn btn-outline-danger">
                                                <i class="bi bi-x"></i>
                                            </a>
                                        @endif
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-6 text-end">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-outline-secondary dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-filter me-1"></i> Filter
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('customers.index') }}">All Customers</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="{{ route('customers.index') }}?sort=recent">Recently Added</a></li>
                                        <li><a class="dropdown-item" href="{{ route('customers.index') }}?sort=name">By
                                                Name</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Customers Table -->
                        <div class="table-responsive">
                            <table class="table table-hover table-centered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Customer</th>
                                        <th>Contact Info</th>
                                        <th>Address</th>
                                        <th>Company</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($customers as $customer)
                                        <tr>
                                            <td>{{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <div
                                                            class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center">
                                                            <span
                                                                class="text-white fw-bold">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <h5 class="mb-0 fs-14">{{ $customer->name }}</h5>
                                                        <small class="text-muted">ID: {{ $customer->id }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <div><i class="bi bi-envelope me-1 text-muted"></i>
                                                        {{ $customer->email }}</div>
                                                    <div><i class="bi bi-telephone me-1 text-muted"></i>
                                                        {{ $customer->phone }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="text-muted">
                                                    <div>{{ $customer->address }}</div>
                                                    <div>{{ $customer->city }}, {{ $customer->state }}
                                                        {{ $customer->zip_code }}</div>
                                                    <div>{{ $customer->country }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($customer->company_name)
                                                    <span
                                                        class="badge bg-light text-dark">{{ $customer->company_name }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href="{{ route('customers.show', $customer->id) }}"
                                                        class="btn btn-sm btn-outline-primary" title="View">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <a href="{{ route('customers.edit', $customer->id) }}"
                                                        class="btn btn-sm btn-outline-secondary" title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal{{ $customer->id }}" title="Delete">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>

                                                <!-- Delete Modal -->
                                                <div class="modal fade" id="deleteModal{{ $customer->id }}" tabindex="-1"
                                                    aria-labelledby="deleteModalLabel{{ $customer->id }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="deleteModalLabel{{ $customer->id }}">
                                                                    Confirm Delete
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Are you sure you want to delete customer
                                                                    <strong>{{ $customer->name }}</strong>?
                                                                </p>
                                                                <p class="text-danger">This action cannot be undone.</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Cancel</button>
                                                                <form
                                                                    action="{{ route('customers.destroy', $customer->id) }}"
                                                                    method="POST" style="display: inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">Delete
                                                                        Customer</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">
                                                <div class="text-muted">
                                                    <i class="bi bi-people display-4 d-block mb-2"></i>
                                                    <h4>No Customers Found</h4>
                                                    <p>Get started by adding your first customer.</p>
                                                    <a href="{{ route('customers.create') }}" class="btn btn-primary">
                                                        <i class="bi bi-plus-circle me-1"></i> Add Customer
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if ($customers->hasPages())
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Showing {{ $customers->firstItem() }} to {{ $customers->lastItem() }} of
                                            {{ $customers->total() }} entries
                                        </div>
                                        <nav>
                                            {{ $customers->links() }}
                                        </nav>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .avatar-sm {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }

        .search-form .input-group {
            max-width: 400px;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
        }
    </style>
@endsection
