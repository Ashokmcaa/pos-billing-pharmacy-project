@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>User Details</h1>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $user->name }}</h5>
                <p class="card-text"><strong>Email:</strong> {{ $user->email }}</p>
                <p class="card-text"><strong>Role:</strong> {{ $user->role }}</p>
                <p class="card-text"><strong>Created:</strong> {{ $user->created_at->format('Y-m-d') }}</p>

                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </div>
@endsection
