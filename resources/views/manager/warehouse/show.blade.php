@extends('layouts.manager')

@section('title', 'Warehouse Details - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Warehouse Details</h1>
        <p class="mb-2">Information about the warehouse location.</p>
        <div class="card shadow mb-2">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Warehouse: {{ $warehouse->warehouse_name }} ({{ $warehouse->warehouse_code }})</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Warehouse Code:</strong> {{ $warehouse->warehouse_code }}</p>
                        <p><strong>Warehouse Name:</strong> {{ $warehouse->warehouse_name }}</p>
                        <p><strong>Address:</strong> {{ $warehouse->address ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Created At:</strong> {{ $warehouse->created_at->format('d M Y, H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $warehouse->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <hr>
                <a href="{{ route('manager.warehouses.edit', $warehouse->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('manager.warehouses.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
        </div>
    </div>
@endsection
