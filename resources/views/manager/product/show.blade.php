@extends('layouts.admin')

@section('title', 'Product Details - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Product Details</h1>
        <p class="mb-4">Comprehensive information about product: <strong>{{ $product->name }}</strong>.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product: {{ $product->name }} ({{ $product->sku }})</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <p><strong>SKU:</strong> {{ $product->sku }}</p>
                        <p><strong>Name:</strong> {{ $product->name }}</p>
                        <p><strong>Description:</strong> {{ $product->description ?? 'N/A' }}</p>
                        <p><strong>Category:</strong> {{ $product->category->category_name ?? 'N/A' }}</p>
                        <p><strong>Unit:</strong> {{ $product->unit->name ?? 'N/A' }}</p>
                        <p><strong>Supplier:</strong> {{ $product->supplier->supplier_name ?? 'N/A' }}</p>
                        <p><strong>Price:</strong> Rp{{ number_format($product->price, 2, ',', '.') }}</p>
                        <p><strong>Status:</strong> {{ ucfirst($product->status) }}</p>
                    </div>
                    <div class="col-lg-6">
                        <p><strong>Stock Quantity:</strong> {{ $product->stock_quantity }}</p>
                        <p><strong>Minimum Stock Level:</strong> {{ $product->min_stock_level }}</p>
                        <p><strong>Maximum Stock Level:</strong> {{ $product->max_stock_level ?? 'N/A' }}</p>
                        <p><strong>Weight:</strong> {{ $product->weight ? $product->weight . ' kg' : 'N/A' }}</p>
                        <p><strong>Dimensions:</strong> {{ $product->dimensions ?? 'N/A' }}</p>
                        <p><strong>Last Stock Update:</strong> {{ $product->last_stock_update ? \Carbon\Carbon::parse($product->last_stock_update)->format('d M Y') : 'N/A' }}</p>
                        <p><strong>Created At:</strong> {{ $product->created_at->format('d M Y, H:i') }}</p>
                        <p><strong>Last Updated:</strong> {{ $product->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <hr>
                <a href="{{ route('manager.products.edit', $product->id) }}" class="btn btn-warning">Edit Product</a>
                <a href="{{ route('manager.products.index') }}" class="btn btn-secondary">Back to Products List</a>
            </div>
        </div>
    </div>
     <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
