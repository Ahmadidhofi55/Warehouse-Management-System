@extends('layouts.manager')

@section('title', 'Unit Details: ' . $unit->name)

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Unit Details</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">{{ $unit->name }} ({{ $unit->short_code ?? 'N/A' }})</h6>
            <div>
                <a href="{{ route('manager.units.edit', $unit->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('manager.units.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Name:</strong> {{ $unit->name }}</p>
                    <p><strong>Short Code:</strong> {{ $unit->short_code ?? 'N/A' }}</p>
                    <p><strong>Status:</strong> {!! $unit->is_active ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>' !!}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Description:</strong><br>{{ $unit->description ?? 'N/A' }}</p>
                    <p><strong>Created At:</strong> {{ $unit->created_at->format('d M Y, H:i') }}</p>
                    <p><strong>Last Updated:</strong> {{ $unit->updated_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="/vendor/jquery/jquery.min.js"></script>
@endsection
