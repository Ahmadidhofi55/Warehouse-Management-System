@extends('layouts.admin')

@section('title', 'User Details - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">User Details: {{ $user->name }}</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">User Information</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>ID:</strong> {{ $user->id }}</p>
                        <p><strong>Name:</strong> {{ $user->name }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Role:</strong>
                            <span
                                class="badge badge-{{ $user->role == 'administrator' ? 'danger' : ($user->role == 'manager' ? 'warning' : 'info') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Email Verified At:</strong>
                            {{ $user->email_verified_at ? $user->email_verified_at->format('d M Y H:i') : 'N/A' }}</p>
                        <p><strong>Created At:</strong> {{ $user->created_at->format('d M Y H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $user->updated_at->format('d M Y H:i') }}</p>
                    </div>
                </div>
                <hr>
                <a href="{{ route('admin.Users.edit', $user->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.Users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
