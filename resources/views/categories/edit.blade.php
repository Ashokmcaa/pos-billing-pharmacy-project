@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Edit Category</h4>
                        <span class="badge bg-info">Products: {{ $category->products()->count() }}</span>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('categories.update', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Category Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name', $category->name) }}"
                                            required maxlength="255" placeholder="Enter category name">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                            rows="4" maxlength="1000" placeholder="Enter category description (optional)">{{ old('description', $category->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror>
                                        <div class="form-text">
                                            <span id="charCount">{{ strlen($category->description) }}</span>/1000 characters
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <h6 class="card-title">Category Information</h6>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <small class="text-muted">Created:</small><br>
                                                        {{-- <strong>{{ $category->created_at->format('M d, Y H:i') }}</strong> --}}
                                                        <strong>{{ $category->created_at?->format('M d, Y H:i') ?? 'N/A' }}</strong>

                                                    </div>
                                                    <div class="col-md-6">
                                                        <small class="text-muted">Last Updated:</small><br>
                                                        {{-- <strong>{{ $category->updated_at->format('M d, Y H:i') }}</strong> --}}
                                                        <strong>{{ $category->updated_at?->format('M d, Y H:i') ?? 'N/A' }}</strong>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left"></i> Back to Categories
                                            </a>
                                        </div>
                                        <div>
                                            @if ($category->products()->count() === 0)
                                                <button type="button" class="btn btn-danger me-2" data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            @endif
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-save"></i> Update Category
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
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
                        <p class="text-danger">This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Category</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const descriptionTextarea = document.getElementById('description');
            const charCount = document.getElementById('charCount');

            function updateCharCount() {
                charCount.textContent = descriptionTextarea.value.length;
            }

            descriptionTextarea.addEventListener('input', updateCharCount);
        });
    </script>
@endsection
