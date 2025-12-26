@extends('layouts.app')

@section('title', 'Settings Details')

@section('content')
    <div class="container">
        <h1 class="mb-4">Application Settings</h1>

        <div class="mb-3">
            <a href="{{ route('settings.index') }}" class="btn btn-secondary">Back</a>
            <a href="{{ route('settings.edit', $settings->id) }}" class="btn btn-primary">Edit</a>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th>Site Name</th>
                            <td>{{ $settings->site_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Company Name</th>
                            <td>{{ $settings->company_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $settings->email ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $settings->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Address</th>
                            <td>{{ $settings->address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tax Percentage (%)</th>
                            <td>{{ $settings->tax_percentage ?? 0 }}</td>
                        </tr>
                        <tr>
                            <th>Logo</th>
                            <td>
                                @if (!empty($settings->logo))
                                    <img src="{{ Storage::url($settings->logo) }}" alt="Logo" height="60">
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $settings->created_at?->format('d-M-Y H:i') ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Updated At</th>
                            <td>{{ $settings->updated_at?->format('d-M-Y H:i') ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
