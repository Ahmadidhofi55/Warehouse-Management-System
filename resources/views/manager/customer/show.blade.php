@extends('layouts.manager')

@section('title', 'Customer Details - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Customer Details</h1>
        <p class="mb-2">Information about the customer.</p>
        <div class="card shadow mb-2">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Customer: {{ $customer->customer_name }}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Customer Name:</strong> {{ $customer->customer_name }}</p>
                        <p><strong>Contact Person:</strong> {{ $customer->contact_person ?? 'N/A' }}</p>
                        <p><strong>Phone:</strong> {{ $customer->phone ?? 'N/A' }}</p>
                        <p><strong>Address:</strong> {{ $customer->address ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Created At:</strong> {{ $customer->created_at->format('d M Y, H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $customer->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <hr>
                <a href="{{ route('manager.customers.edit', $customer->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('manager.customers.index') }}" class="btn btn-secondary">Back to List</a>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
