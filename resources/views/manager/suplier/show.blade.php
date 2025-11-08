@extends('layouts.manager')

@section('title', 'Supplier Details - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Supplier Details</h1>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Supplier: {{ $supplier->supplier_name }}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Supplier Name:</strong> {{ $supplier->supplier_name }}</p>
                        <p><strong>Contact Person:</strong> {{ $supplier->contact_person ?? 'N/A' }}</p>
                        <p><strong>Phone:</strong> {{ $supplier->phone ?? 'N/A' }}</p>
                        <p><strong>Address:</strong> {{ $supplier->address ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Created At:</strong> {{ $supplier->created_at->format('d M Y, H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $supplier->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <hr>
                <a href="{{ route('manager.suppliers.edit', $supplier->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('manager.suppliers.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
