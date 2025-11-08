@extends('layouts.manager')
@section('title', 'Product Locations - Warehouse Management System')
@section('content')
    <link rel="stylesheet" href="/css/datatables.css">

    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Product Locations</h1>
        <p class="mb-4">Manage product storage locations within warehouses here. You can add, view, edit, or delete product
            location details.</p>

        {{-- Session Messages --}}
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

        {{-- DataTables Card --}}
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Product Locations List</h6>
                <a href="{{ route('manager.productlocation.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add New Product Location
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="product-locations-table" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Product Name</th>
                                <th>Warehouse Name</th>
                                <th>Rack Number</th>
                                <th>Shelf Code</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Data will be loaded via AJAX --}}
                        </tbody>
                    </table>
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
    <script src="/js/jquerydatatable.js"></script>
    <script>
        $(document).ready(function() {
            $('#product-locations-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('manager.productlocations.data') }}',
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'product_name',
                        name: 'product.name'
                    },
                    {
                        data: 'warehouse_name',
                        name: 'warehouse.name'
                    },
                    {
                        data: 'rack_number',
                        name: 'rack_number'
                    },
                    {
                        data: 'shelf_code',
                        name: 'shelf_code',
                        defaultContent: 'N/A'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                language: {
                    processing: "Loading...",
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    zeroRecords: "No matching records found",
                    emptyTable: "No product locations available in the table",
                    paginate: {
                        first: "First",
                        previous: "Previous",
                        next: "Next",
                        last: "Last"
                    }
                }
            });
            $('#product-locations-table').on('click', '.delete-btn', function() {
                var id = $(this).data('id');
                var productName = $(this).data('product_name');
                var warehouseName = $(this).data('warehouse_name');
                var rackNumber = $(this).data('rack_number');
                $('#modalProductName').text(productName);
                $('#modalWarehouseName').text(warehouseName);
                $('#modalRackNumber').text(rackNumber);
                var deleteUrl = '{{ route('manager.productlocation.destroy', ':id') }}';
                deleteUrl = deleteUrl.replace(':id', id);
                $('#deleteProductLocationForm').attr('action', deleteUrl);
            });
        });
    </script>
@endsection
