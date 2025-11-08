@extends('layouts.admin')
@section('title', 'Activity Logs - Warehouse Management System')
@section('content')
    <link rel="stylesheet" href="/css/highlight.css">
    <link rel="stylesheet" href="/css/datatables.css">
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to delete this activity log entry? This action cannot be undone.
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
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">System Activity Logs</h1>
        <p class="mb-4">This table shows recent activities performed within the system.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Activity Log List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="activitylogtable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Timestamp</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Detail</th>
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
    <script src="/js/highlight.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#activitylogtable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.activitylog.data') }}',
                order: [
                    [1, 'desc']
                ],
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'user_name',
                        name: 'user.name',
                        defaultContent: 'System',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                    {
                        data: 'id',
                        name: 'detail',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            let viewUrl =
                                '{{ route('admin.activitylog.show', ['id' => '__id__']) }}';
                            viewUrl = viewUrl.replace('__id__', data);

                            let buttons = '<a href="' + viewUrl +
                                '" class="btn btn-info btn-sm mx-1" title="View Details">' +
                                '<i class="fas fa-eye"></i>' +
                                '</a>';
                            buttons +=
                                '<button type="button" class="btn btn-danger btn-sm mx-1 delete-btn" ' +
                                'data-id="' + data +
                                '" data-toggle="modal" data-target="#deleteConfirmationModal" title="Delete">' +
                                '<i class="fas fa-trash"></i>' +
                                '</button>';

                            return buttons;
                        }
                    }
                ],
                columnDefs: [{
                    targets: 1,
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            if (data) {
                                var date = new Date(data);
                                return date.toLocaleDateString('id-ID', {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric'
                                }) + ' ' + date.toLocaleTimeString(
                                    'id-ID');
                            }
                            return 'N/A';
                        }
                        return data;
                    }
                }],
                language: {
                    processing: "Loading...",
                    search: "Search:",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    infoFiltered: "(filtered from _MAX_ total entries)",
                    zeroRecords: "No matching records found",
                    emptyTable: "No activity logs available in the table",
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
    <script>
        hljs.highlightAll();
    </script>
@endsection
