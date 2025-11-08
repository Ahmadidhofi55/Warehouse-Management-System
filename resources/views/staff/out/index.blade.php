@extends('layouts.staf')

@section('title', 'Outbound Orders - Staff WMS')

@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Outbound Orders</h1>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Manage Outbound Orders</h6>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form action="{{ route('staff.outboundorders.index') }}" method="GET" class="form-inline">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control bg-light border-0 small"
                                    placeholder="Search by Order # or Customer..." aria-label="Search"
                                    value="{{ request('search') }}">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search fa-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6 text-right">
                        <form action="{{ route('staff.outboundorders.index') }}" method="GET"
                            class="form-inline justify-content-end">
                            <label for="statusFilter" class="mr-2">Filter by Status:</label>
                            <select name="status" id="statusFilter" class="form-control" onchange="this.form.submit()">
                                <option value="">All</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}"
                                        {{ request('status') == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            @if (request('search'))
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
                                <th>Order Number</th>
                                <th>Customer</th>
                                <th>Order Date</th>
                                <th>Shipping Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($outboundOrders as $order)
                                <tr>
                                    <td>{{ $order->order_number }}</td>
                                    <td>{{ $order->customer->customer_name ?? 'N/A' }}</td>
                                    <td>{{ $order->order_date->format('d M Y') }}</td>
                                    <td>{{ $order->shipping_date ? $order->shipping_date->format('d M Y') : 'N/A' }}</td>
                                    <td>
                                        @php
                                            $badgeClass = 'badge-secondary';
                                            if ($order->status == 'Picking') {
                                                $badgeClass = 'badge-info';
                                            } elseif ($order->status == 'Packed') {
                                                $badgeClass = 'badge-warning';
                                            } elseif ($order->status == 'Shipped') {
                                                $badgeClass = 'badge-success';
                                            }
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $order->status }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('staff.outboundorders.show', $order->id) }}"
                                            class="btn btn-info btn-sm" title="View Details / Process">
                                            <i class="fas fa-eye"></i> 
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No outbound orders found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-center">
                        {{ $outboundOrders->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
