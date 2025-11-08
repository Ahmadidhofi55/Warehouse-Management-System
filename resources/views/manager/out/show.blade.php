@extends('layouts.manager')

@section('title', 'Outbound Order Details - Warehouse Management System')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Outbound Order Details</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Order Number: {{ $outboundOrder->order_number }}</h6>
                <div>
                    <a href="{{ route('manager.manager.outboundorders.update', $outboundOrder->id) }}" class="btn btn-secondary btn-sm mr-2" target="_blank" title="Print as PDF">
                        <i class="fas fa-print"></i> Print PDF
                    </a>
                    <a href="{{ route('manager.manager.outboundorders.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Customer:</strong> {{ $outboundOrder->customer->customer_name ?? 'N/A' }}</p>
                        <p><strong>Order Date:</strong> {{ $outboundOrder->order_date->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong>
                            @php
                                $badgeClass = 'secondary';
                                switch ($outboundOrder->status) {
                                    case 'Pending': $badgeClass = 'info'; break;
                                    case 'Picking': $badgeClass = 'warning'; break;
                                    case 'Packed': $badgeClass = 'primary'; break;
                                    case 'Shipped': $badgeClass = 'success'; break;
                                }
                            @endphp
                            <span class="badge badge-{{ $badgeClass }}">{{ ucfirst($outboundOrder->status) }}</span>
                        </p>
                        <p><strong>Shipping Date:</strong> {{ $outboundOrder->shipping_date ? $outboundOrder->shipping_date->format('d M Y') : 'N/A' }}</p>
                    </div>
                </div>

                <h6 class="font-weight-bold">Order Details</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Quantity Ordered</th>
                            </tr>
                        </thead>
                        <tbody>
                           @forelse($outboundOrder->details as $detail)
                                <tr>
                                    <td>{{ $detail->product->name ?? 'N/A' }}</td>
                                    <td>{{ $detail->product->sku ?? 'N/A' }}</td>
                                    <td>{{ $detail->quantity_ordered }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">No items found for this order.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($outboundOrder->status != 'Shipped' && $outboundOrder->status != 'Cancelled')
                    <hr>
                    <h6 class="font-weight-bold mt-4">Process Shipment</h6>
                    <p>Click the button below to confirm that all items in this order have been shipped. This action will deduct the stock.</p>
                    <button type="button" class="btn btn-success mt-2" data-toggle="modal" data-target="#shipOrderConfirmationModal">
                        <i class="fas fa-truck"></i> Confirm and Ship Order
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="modal fade" id="shipOrderConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="shipOrderConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="shipOrderConfirmationModalLabel">Confirm Shipment</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to mark outbound order <strong>{{ $outboundOrder->order_number }}</strong> as shipped?
                    This action will deduct stock from inventory and cannot be undone.
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <form id="shipOrderForm" action="{{ route('manager.manager.outboundorders.update', $outboundOrder->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">Ship Order</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
