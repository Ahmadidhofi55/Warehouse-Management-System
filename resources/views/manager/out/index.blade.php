@extends('layouts.manager')
@section('title', 'Outbound Orders - Warehouse Management System')
@section('content')
    <link rel="stylesheet" href="/css/datatables.css">
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Outbound Orders</h1>
        <p class="mb-4">List of all outgoing goods orders (Sales Orders).</p>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span
                        aria-hidden="true">&times;</span></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Outbound Orders List</h6>
                <a href="{{ route('manager.manager.outboundorders.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Create New Outbound Order
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="outboundordertable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Order Number</th>
                                <th>Customer</th>
                                <th>Order Date</th>
                                <th>Shipping Date</th>
                                <th>Status</th>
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

    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog"
        aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Delete Outbound Order</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete outbound order <strong id="modalOrderNumber"></strong>? This action
                    cannot be undone.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" action="">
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
            $('#outboundordertable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{{ route('manager.manager.outboundorders.data') }}',
                    type: 'GET'
                },
                order: [[3, 'desc']],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'order_number', name: 'order_number' },
                    { data: 'customer_name', name: 'customer.customer_name', defaultContent: 'N/A' },
                    { data: 'order_date', name: 'order_date' },
                    { data: 'shipping_date', name: 'shipping_date', defaultContent: 'N/A' },
                    { data: 'status_badge', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                language: {
                    "sEmptyTable":     "No data is available in this table",
                    "sProcessing":     "Processing...",
                    "sLengthMenu":     "Show _MENU_ data",
                    "sZeroRecords":    "No matching data found",
                    "sInfo":           "Showing _START_ to _END_ of _TOTAL_ entries",
                    "sInfoEmpty":      "Showing 0 to 0 of 0 entries",
                    "sInfoFiltered":   "(filtered from a total of _MAX_ data)",
                    "sInfoPostFix":    "",
                    "sSearch":         "Find:",
                    "sUrl":            "",
                    "oPaginate": {
                        "sFirst":    "First",
                        "sPrevious": "Previously",
                        "sNext":     "Next",
                        "sLast":     "Last"
                    },
                    "oAria": {
                        "sSortAscending":  ": activate to sort the column in ascending order",
                        "sSortDescending": ": activate to sort the column in descending order"
                    }
                }
            });
            $('#outbound-orders-table').on('click', '.delete-btn', function() {
                var orderId = $(this).data('id');
                var orderNumber = $(this).data('order_number');
                var form = $('#deleteForm');
                form.attr('action', '/admin/outbound-orders/' + orderId);
                $('#modalOrderNumber').text(orderNumber);
            });
        });
    </script>
@endsection
