@extends('layouts.staf')

@section('title', 'Product Location Lookup - Staff WMS')

@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Product Location Lookup</h1>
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

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Find Where Products Are Stored</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('staff.productlocation.index') }}" method="GET" class="mb-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control bg-light border-0 small"
                            placeholder="Enter Product Name or SKU to find its location..." aria-label="Search"
                            value="{{ $searchTerm ?? '' }}" required>
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-search fa-sm"></i> Search
                            </button>
                        </div>
                    </div>
                </form>

                @if (isset($products) && $products->isNotEmpty())
                    <h5 class="mt-4 mb-3">Search Results for "{{ $searchTerm }}"</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>SKU</th>
                                    <th>Total Stock</th>
                                    <th>Locations Found</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->sku }}</td>
                                        <td>{{ $product->stock_quantity }}</td>
                                        <td>
                                            @forelse ($product->productLocations as $productLocation)
                                                <div class="mb-1">
                                                    <strong>Warehouse:</strong>
                                                    {{ $productLocation->warehouse->warehouse_name ?? 'N/A' }}<br>
                                                    <strong>Rack:</strong> {{ $productLocation->rack_number ?? 'N/A' }}<br>
                                                    <strong>Shelf:</strong> {{ $productLocation->shelf_code ?? 'N/A' }}
                                                    @if ($productLocation->special_notes)
                                                        <br><small class="text-muted">Notes:
                                                            {{ $productLocation->special_notes }}</small>
                                                    @endif
                                                </div>
                                                @if (!$loop->last)
                                                    <hr class="my-1">
                                                @endif
                                            @empty
                                                <span class="text-muted">No specific location assigned for this
                                                    product.</span>
                                            @endforelse
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @elseif (isset($searchTerm) && $searchTerm !== '')
                    <div class="alert alert-warning mt-4">
                        No products found matching "{{ $searchTerm }}".
                    </div>
                @else
                    <div class="alert alert-info mt-4">
                        Enter a product name or SKU in the search bar to find its location.
                    </div>
                @endif
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
