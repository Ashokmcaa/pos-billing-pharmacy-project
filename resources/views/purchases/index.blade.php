@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h3>🧾 Purchase List</h3>
        <div class="d-flex justify-content-between align-items-center mb-3">

            <a href="{{ route('purchase.create') }}" class="btn btn-primary">Add Purchase</a>
        </div>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice No</th>
                    <th>Purchase Date</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchases as $index => $purchase)
                    <tr>
                        <td>{{ ($purchases->currentPage() - 1) * $purchases->perPage() + $loop->iteration }}</td>
                        <td>{{ $purchase->invoice_no }}</td>
                        <td>{{ $purchase->purchase_date }}</td>
                        <td>{{ number_format($purchase->total, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Custom Pagination -->
        <div class="d-flex justify-content-center">
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-lg">
                    {{-- Previous Page Link --}}
                    @if ($purchases->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link"
                                style="background: linear-gradient(135deg, #cccccc, #999999); color: #666; border: none;">
                                &laquo;
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $purchases->previousPageUrl() }}"
                                style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none;">
                                &laquo;
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($purchases->getUrlRange(1, $purchases->lastPage()) as $page => $url)
                        @if ($page == $purchases->currentPage())
                            <li class="page-item active">
                                <span class="page-link"
                                    style="background: linear-gradient(135deg, #ff6b6b, #ee5a24); color: white; border: none;">
                                    {{ $page }}
                                </span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}"
                                    style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none;">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($purchases->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $purchases->nextPageUrl() }}"
                                style="background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none;">
                                &raquo;
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link"
                                style="background: linear-gradient(135deg, #cccccc, #999999); color: #666; border: none;">
                                &raquo;
                            </span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>

        {{-- Show pagination info --}}
        <div class="text-center mt-2">
            <p class="text-muted">
                Showing {{ ($purchases->currentPage() - 1) * $purchases->perPage() + 1 }}
                to {{ min($purchases->currentPage() * $purchases->perPage(), $purchases->total()) }}
                of {{ $purchases->total() }} entries
            </p>
        </div>
    </div>

    <style>
        .page-link {
            margin: 0 2px;
            border-radius: 8px !important;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .page-link:hover:not(.disabled) {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .pagination {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 5px;
        }
    </style>
@endsection
