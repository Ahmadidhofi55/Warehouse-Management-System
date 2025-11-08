@extends('layouts.staf')

@section('title', 'Inbound Order Details - Staff WMS')

@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Inbound Order #{{ $inboundOrder->order_number }}</h1>
            <a href="{{ route('staff.inboundorders.index') }}" class="btn btn-sm btn-primary shadow-sm">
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
                Please fix the following errors:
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
                        <p><strong>Order Number:</strong> {{ $inboundOrder->order_number }}</p>
                        <p><strong>Supplier:</strong> {{ $inboundOrder->supplier->supplier_name ?? 'N/A' }}</p>
                        <p><strong>Expected Date:</strong>
                            {{ \Carbon\Carbon::parse($inboundOrder->expected_date)->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong>
                            @php
                                $badgeClass = 'badge-secondary';
                                if ($inboundOrder->status == 'Completed') {
                                    $badgeClass = 'badge-success';
                                } elseif (
                                    $inboundOrder->status == 'Receiving' ||
                                    $inboundOrder->status == 'Partially Received'
                                ) {
                                    $badgeClass = 'badge-warning';
                                }
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ $inboundOrder->status }}</span>
                        </p>
                        <p><strong>Order Created:</strong> {{ $inboundOrder->created_at->format('d M Y H:i') }}</p>
                        <p><strong>Received Date:</strong>
                            {{ $inboundOrder->received_date ? \Carbon\Carbon::parse($inboundOrder->received_date)->format('d M Y') : 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if ($inboundOrder->status != 'Completed')
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Receive Items</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('staff.inboundorders.recieve', $inboundOrder->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>SKU</th>
                                        <th>Qty Expected</th>
                                        <th>Qty Received (Current)</th>
                                        <th>Qty to Receive (Now)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($inboundOrder->details as $item)
                                        <tr>
                                            <td>{{ $item->product->name ?? 'Product Not Found' }}</td>
                                            <td>{{ $item->product->sku ?? 'N/A' }}</td>
                                            <td>{{ $item->quantity_expected }}</td>
                                            <td>{{ $item->quantity_received }}</td>
                                            <td>
                                                @php
                                                    $remaining = $item->quantity_expected - $item->quantity_received;
                                                @endphp
                                                <input type="number" name="received_quantities[{{ $item->id }}]"
                                                    class="form-control" value="0" min="0"
                                                    max="{{ $remaining }}"
                                                    @if ($remaining <= 0) disabled @endif>
                                                @if ($remaining <= 0)
                                                    <small class="text-success">All items received</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No items found in this order.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @php
                            $hasRemainingItems =
                                $inboundOrder->details->where('quantity_received', '<', 'quantity_expected')->count() >
                                0;
                        @endphp

                        <button type="submit" class="btn btn-success mt-3"
                            @if (!$hasRemainingItems) disabled @endif>
                            <i class="fas fa-check"></i> Process Reception
                        </button>
                    </form>
                </div>
            </div>
        @else
            <div class="alert alert-success text-center">
                <i class="fas fa-check-circle"></i> This inbound order has been fully received and completed.
            </div>
        @endif

    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
