@extends('layouts.manager ')

@section('title', 'Edit Product Location - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Edit Product Location</h1>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Please fix the following errors:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Edit Product Location Details</h6>
                <a href="{{ route('manager.productlocation.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('manager.productlocation.update', $productLocation->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group mb-3">
                        <label for="product_id">Product <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id"
                            class="form-control @error('product_id') is-invalid @enderror" required>
                            <option value="">Select a Product</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                    {{ (old('product_id', $productLocation->product_id) == $product->id) ? 'selected' : '' }}>
                                    {{ $product->name }} (SKU: {{ $product->sku }})
                                </option>
                            @endforeach
                        </select>
                        @error('product_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Warehouse Selection --}}
                    <div class="form-group mb-3">
                        <label for="warehouse_id">Warehouse <span class="text-danger">*</span></label>
                        <select name="warehouse_id" id="warehouse_id"
                            class="form-control @error('warehouse_id') is-invalid @enderror" required>
                            <option value="">Select a Warehouse</option>
                            @foreach ($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}"
                                    {{ (old('warehouse_id', $productLocation->warehouse_id) == $warehouse->id) ? 'selected' : '' }}>
                                    {{ $warehouse->warehouse_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('warehouse_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Rack Number --}}
                    <div class="form-group mb-3">
                        <label for="rack_number">Rack Number <span class="text-danger">*</span></label>
                        <input type="text" name="rack_number" id="rack_number"
                            class="form-control @error('rack_number') is-invalid @enderror"
                            value="{{ old('rack_number', $productLocation->rack_number) }}" required>
                        @error('rack_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Shelf Code --}}
                    <div class="form-group mb-3">
                        <label for="shelf_code">Shelf Code (Optional)</label>
                        <input type="text" name="shelf_code" id="shelf_code"
                            class="form-control @error('shelf_code') is-invalid @enderror"
                            value="{{ old('shelf_code', $productLocation->shelf_code) }}">
                        @error('shelf_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Special Notes --}}
                    <div class="form-group mb-3">
                        <label for="special_notes">Special Notes (Optional)</label>
                        <textarea name="special_notes" id="special_notes"
                            class="form-control @error('special_notes') is-invalid @enderror" rows="3">{{ old('special_notes', $productLocation->special_notes) }}</textarea>
                        @error('special_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="fas fa-save"></i> Update Product Location
                    </button>
                </form>
            </div>
        </div>
    </div>
 <script src="/vendor/jquery/jquery.min.js"></script>
@endsection

