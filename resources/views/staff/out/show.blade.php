@extends('layouts.staf')

@section('title', 'Outbound Order Details - Staff WMS')

@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Outbound Order #{{ $outboundOrder->order_number }}</h1>
            <a href="{{ route('staff.outboundorders.index') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
            </a>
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
                <h6 class="m-0 font-weight-bold text-primary">Order Information</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Order Number:</strong> {{ $outboundOrder->order_number }}</p>
                        <p><strong>Customer:</strong> {{ $outboundOrder->customer->customer_name ?? 'N/A' }}</p>
                        <p><strong>Order Date:</strong> {{ $outboundOrder->order_date->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong>
                            @php
                                $badgeClass = 'badge-secondary';
                                if ($outboundOrder->status == 'Picking') {
                                    $badgeClass = 'badge-info';
                                } elseif ($outboundOrder->status == 'Packed') {
                                    $badgeClass = 'badge-warning';
                                } elseif ($outboundOrder->status == 'Shipped') {
                                    $badgeClass = 'badge-success';
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $outboundOrder->status }}</span>
                        </p>
                        <p><strong>Order Created:</strong> {{ $outboundOrder->created_at->format('d M Y H:i') }}</p>
                        <p><strong>Shipping Date:</strong>
                            {{ $outboundOrder->shipping_date ? $outboundOrder->shipping_date->format('d M Y') : 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Picking List</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Quantity to Pick</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($outboundOrder->details as $item)
                                <tr>
                                    <td>{{ $item->product->name ?? 'Product Not Found' }}</td>
                                    <td>{{ $item->product->sku ?? 'N/A' }}</td>
                                    <td><strong>{{ $item->quantity_ordered }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No items found in this order.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <hr>

                <div class="d-flex justify-content-end">

                    @if ($outboundOrder->status == 'Pending')
                        <form action="{{ route('staff.outboundorders.process', $outboundOrder->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="new_status" value="Picked">
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-boxes"></i> Start Picked
                            </button>
                        </form>
                    @elseif ($outboundOrder->status == 'Picking')
                        <form action="{{ route('staff.outboundorders.process', $outboundOrder->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="new_status" value="Packed">
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-box"></i> Mark as Packed
                            </button>
                        </form>
                    @elseif ($outboundOrder->status == 'Packed')
                        <form id="processStatusForm"
                            action="{{ route('staff.outboundorders.process', $outboundOrder->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="new_status" id="modalNewStatus" value="Shipped">
                            <button type="submit" class="btn btn-primary" id="confirmProcessBtn">Confirm</button>
                        </form>
                    @elseif ($outboundOrder->status == 'Shipped')
                        <div class="alert alert-success text-center">
                            <i class="fas fa-check-circle"></i> This order has been shipped.
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
    <script>
        document.querySelectorAll('form[action*="/process"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to update this order status?')) {
                    e.preventDefault();
                }
            });
        });

        $(document).ready(function() {
            $('#processStatusModal').on('show.bs.modal', function(event) {
                var button = $(event.relatedTarget);
                var newStatus = button.data('new-status');
                var statusText = button.data('status-text');

                var modal = $(this);
                modal.find('#modalNewStatus').val(newStatus);

                modal.find('#modalStatusText').text(statusText.toLowerCase());
                var confirmBtn = modal.find('#confirmProcessBtn');
                confirmBtn.removeClass('btn-info btn-warning btn-success btn-primary');

                if (newStatus === 'Picking') {
                    confirmBtn.addClass('btn-info');
                } else if (newStatus === 'Packed') {
                    confirmBtn.addClass('btn-warning');
                } else if (newStatus === 'Shipped') {
                    confirmBtn.addClass('btn-success');
                } else {
                    confirmBtn.addClass('btn-primary');
                }
            });
        });
    </script>
@endsection
