@extends('layouts.manager')

@section('title', 'Stock Opname - Warehouse Management System')

@section('content')
    <link rel="stylesheet" href="/css/datatables.css">
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Stock Opname</h1>
        <p class="mb-4">
            Perform a physical count of inventory items and compare them with system data.
            Enter the physically found quantity in each row.
        </p>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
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
                <h6 class="m-0 font-weight-bold text-primary">Products for Stock Opname</h6>
            </div>
            <div class="card-body">
                <form id="stockOpnameForm" action="{{ route('manager.stockopname.store') }}" method="POST">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered" id="stockOpnameTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>SKU</th>
                                    <th>Product Name</th>
                                    <th>System Stock</th>
                                    <th>Physical Stock (Input)</th>
                                    <th>Difference</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- DataTables will populate this --}}
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">Submit Stock Opname</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
    <script src="/js/jquerydatatable.js"></script>
    <script>
        $(document).ready(function() {
            var stockOpnameTable = $('#stockOpnameTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('manager.stockopname.data') }}',
                order: [
                    [1, 'asc']
                ],
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'sku',
                        name: 'sku'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'system_stock',
                        name: 'stock_quantity',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'physical_stock_input',
                        name: 'physical_stock_input',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'difference',
                        name: 'difference',
                        orderable: false,
                        searchable: false
                    },
                ],
                drawCallback: function(settings) {
                    $('.physical-stock-input').off('input').on('input', calculateDifference);
                },
                language: {
                    processing: "Loading product data...",
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "No data available",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    zeroRecords: "No matching products found",
                    emptyTable: "No products available for stock opname",
                    paginate: {
                        first: "First",
                        previous: "Previous",
                        next: "Next",
                        last: "Last"
                    }
                }
            });

            function calculateDifference() {
                let productId = $(this).data('product-id');
                let physicalStock = parseInt($(this).val()) || 0;
                let systemStock = parseInt($('.system-stock-value[data-product-id="' + productId + '"]').text()) ||
                    0;
                let difference = physicalStock - systemStock;

                let differenceSpan = $('.difference-value[data-product-id="' + productId + '"]');
                differenceSpan.text(difference);
                differenceSpan.removeClass('text-success text-danger text-muted');
                if (difference > 0) {
                    differenceSpan.addClass('text-success');
                } else if (difference < 0) {
                    differenceSpan.addClass('text-danger');
                } else {
                    differenceSpan.addClass('text-muted');
                }
            }
            $('#stockOpnameTable tbody').on('input', '.physical-stock-input', calculateDifference);

        });
    </script>
@endsection
