@extends('layouts.app')

@section('title', 'Edit Settings')

@section('content')
    <div class="container">
        <h1 class="mb-4">Edit Application Settings</h1>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('settings.update', $settings->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Site Name <span class="text-danger">*</span></label>
                <input type="text" name="site_name" class="form-control"
                    value="{{ old('site_name', $settings->site_name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Company Name <span class="text-danger">*</span></label>
                <input type="text" name="company_name" class="form-control"
                    value="{{ old('company_name', $settings->company_name) }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $settings->email) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings->phone) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $settings->address) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Tax Percentage (%)</label>
                <input type="number" name="tax_percentage" class="form-control" min="0" max="100"
                    value="{{ old('tax_percentage', $settings->tax_percentage) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-control">
                @if (!empty($settings->logo))
                    <div class="mt-2">
                        <img src="{{ Storage::url($settings->logo) }}" alt="Logo" height="60">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Update Settings</button>
            <a href="{{ route('settings.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection
