@extends('layouts.staf') 

@section('title', 'Product Stock - Staff WMS')

@section('content')
<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Product Stock</h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Current Inventory Overview</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('staff.productstock.index') }}" method="GET" class="form-inline">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control bg-light border-0 small" placeholder="Search by Name, SKU, or Description..."
                                aria-label="Search" value="{{ request('search') }}">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-md-6 text-right">
                    <form action="{{ route('staff.productstock.index') }}" method="GET" class="form-inline justify-content-end">
                        <div class="form-check mr-3">
                            <input class="form-check-input" type="checkbox" name="low_stock" value="1" id="lowStockCheck" onchange="this.form.submit()"
                                {{ request('low_stock') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="lowStockCheck">
                                Show Low Stock
                            </label>
                        </div>
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                    </form>
                </div>
            </div>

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
                    <strong>Error!</strong> Please fix the following issues:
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


            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Supplier</th>
                            <th>Unit</th>
                            <th>Current Stock</th>
                            <th>Min Stock Level</th>
                            <th>Last Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>{{ $product->category->category_name ?? 'N/A' }}</td>
                            <td>{{ $product->supplier->supplier_name ?? 'N/A' }}</td>
                            <td>{{ $product->unit->name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $isLowStock = $product->stock_quantity <= ($product->min_stock_level > 0 ? $product->min_stock_level : 10);
                                @endphp
                                @if ($isLowStock)
                                    <span class="badge badge-danger">{{ $product->stock_quantity }} (Low)</span>
                                @else
                                    <span class="badge badge-success">{{ $product->stock_quantity }}</span>
                                @endif
                            </td>
                            <td>{{ $product->min_stock_level ?? 'N/A' }}</td>
                            <td>{{ $product->last_stock_update ? \Carbon\Carbon::parse($product->last_stock_update)->format('d M Y H:i') : 'N/A' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No products found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
                <div class="d-flex justify-content-center">
                    {{ $products->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
<script src="/vendor/jquery/jquery.min.js"></script>
@endsection