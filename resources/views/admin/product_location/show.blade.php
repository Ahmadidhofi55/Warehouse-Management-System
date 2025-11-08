@extends('layouts.admin')

@section('title', 'Product Location Details - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        {{-- Header Halaman --}}
        <h1 class="h3 mb-4 text-gray-800">Product Location Details</h1>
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

        {{-- Detail Card --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Details for Product Location</h6>
                <a href="{{ route('admin.product_locations.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Product:</label>
                            <p class="form-control-static">{{ $productLocation->product->name ?? 'N/A' }} (SKU:
                                {{ $productLocation->product->sku ?? 'N/A' }})</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Warehouse:</label>
                            <p class="form-control-static">{{ $productLocation->warehouse->warehouse_name ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Rack Number:</label>
                            <p class="form-control-static">{{ $productLocation->rack_number }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Shelf Code:</label>
                            <p class="form-control-static">{{ $productLocation->shelf_code ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold">Special Notes:</label>
                    <p class="form-control-static">{{ $productLocation->special_notes ?? 'N/A' }}</p>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Created At:</label>
                            <p class="form-control-static">
                                {{ $productLocation->created_at ? $productLocation->created_at->format('d M Y H:i') : 'N/A' }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Last Updated At:</label>
                            <p class="form-control-static">
                                {{ $productLocation->updated_at ? $productLocation->updated_at->format('d M Y H:i') : 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-start">
                    <a href="{{ route('admin.product_locations.edit', $productLocation->id) }}"
                        class="btn btn-warning mr-2">
                        <i class="fas fa-edit"></i> Edit Location
                    </a>
                    <button type="button" class="btn btn-danger" data-toggle="modal"
                        data-target="#deleteProductLocationModal" data-id="{{ $productLocation->id }}"
                        data-product_name="{{ $productLocation->product->name ?? 'N/A' }}"
                        data-warehouse_name="{{ $productLocation->warehouse->name ?? 'N/A' }}"
                        data-rack_number="{{ $productLocation->rack_number }}" title="Delete">
                        <i class="fas fa-trash"></i> Delete Location
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteProductLocationModal" tabindex="-1" role="dialog"
        aria-labelledby="deleteProductLocationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteProductLocationModalLabel">Confirm Delete Product Location</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete the location for product "<strong id="modalProductName"></strong>" in
                    warehouse "<strong id="modalWarehouseName"></strong>" at rack "<strong id="modalRackNumber"></strong>"?
                    This action cannot be undone.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form id="deleteProductLocationForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#deleteProductLocationModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var id = button.data('id');
                var productName = button.data('product_name');
                var warehouseName = button.data('warehouse_name');
                var rackNumber = button.data('rack_number');
                var modal = $(this);
                modal.find('#modalProductName').text(productName);
                modal.find('#modalWarehouseName').text(warehouseName);
                modal.find('#modalRackNumber').text(rackNumber);
                var deleteUrl = '{{ route('admin.product_locations.destroy', ':id') }}';
                deleteUrl = deleteUrl.replace(':id', id);
                modal.find('#deleteProductLocationForm').attr('action', deleteUrl);
            });
        });
    </script>
@endsection
