@extends('layouts.admin')

@section('title', 'Add Product Location')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Add New Product Location</h1>
        <a href="{{ route('admin.product_locations.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.product_locations.store') }}" method="POST">
                @csrf
                <div class="form-group mb-3">
                    <label for="product_id">Product</label>
                    <select name="product_id" id="product_id" class="form-control" required>
                        <option value="">Select a Product</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }} (SKU: {{ $product->sku }})
                            </option>
                        @endforeach
                    </select>
                    @error('product_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="warehouse_id">Warehouse</label>
                    <select name="warehouse_id" id="warehouse_id" class="form-control" required>
                        <option value="">Select a Warehouse</option>
                        @foreach ($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->warehouse_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('warehouse_id') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="rack_number">Rack Number</label>
                    <input type="text" name="rack_number" id="rack_number" class="form-control" value="{{ old('rack_number') }}" required>
                    @error('rack_number') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="shelf_code">Shelf Code (Optional)</label>
                    <input type="text" name="shelf_code" id="shelf_code" class="form-control" value="{{ old('shelf_code') }}">
                    @error('shelf_code') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="special_notes">Special Notes (Optional)</label>
                    <textarea name="special_notes" id="special_notes" class="form-control" rows="3">{{ old('special_notes') }}</textarea>
                    @error('special_notes') <div class="text-danger">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Add Product Location</button>
            </form>
        </div>
    </div>
     <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
