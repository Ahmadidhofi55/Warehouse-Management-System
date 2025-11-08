@extends('layouts.manager')

@section('title', 'Inventory List - Warehouse Management System')

@section('content')
    <link rel="stylesheet" href="/css/datatables.css">
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Inventory Items</h1>
        <p class="mb-4">Manage all products and items within your inventory.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Inventory Items List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="inventorytable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Category</th>
                                <th>Total Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Data akan dimuat via AJAX --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
    <script src="/js/jquerydatatable.js"></script>
    <script>
        $(document).ready(function() {
            $('#inventorytable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('manager.inventory.data') }}',
                order: [
                    [0, 'asc']
                ],
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'sku',
                        name: 'sku',
                        defaultContent: 'N/A'
                    },
                    {
                        data: 'category_name',
                        name: 'category.name',
                        defaultContent: 'N/A',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'stock_quantity',
                        name: 'stock_quantity'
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
                    emptyTable: "No inventory items available in the table",
                    paginate: {
                        first: "First",
                        previous: "Previous",
                        next: "Next",
                        last: "Last"
                    }
                }
            });
        });
    </script>
@endsection
