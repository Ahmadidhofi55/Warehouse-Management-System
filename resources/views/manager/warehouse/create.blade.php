@extends('layouts.manager')

@section('title', 'Add New Warehouse - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Add New Warehouse</h1>
        <p class="mb-4">Fill out the form below to add a new warehouse location.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Warehouse Details</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('manager.warehouses.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="warehouse_code">Warehouse Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('warehouse_code') is-invalid @enderror"
                               id="warehouse_code" name="warehouse_code"
                               value="{{ old('warehouse_code', $generatedCode ?? '') }}"
                               readonly required>
                        @error('warehouse_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="warehouse_name">Warehouse Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('warehouse_name') is-invalid @enderror" id="warehouse_name" name="warehouse_name" value="{{ old('warehouse_name') }}" required>
                        @error('warehouse_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="address">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address" rows="3">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Add Warehouse</button>
                    <a href="{{ route('manager.warehouses.index') }}" class="btn btn-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
