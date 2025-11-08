@extends('layouts.admin')
@section('title', 'Inbound Order Details - Warehouse Management System')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Inbound Order Details</h1>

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
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {{ session('info') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Order Number: {{ $inboundOrder->order_number }}</h6>
                <div>
                    <a href="{{ route('manager.manager.inboundorders.print_pdf', $inboundOrder->id) }}"
                        class="btn btn-secondary btn-sm mr-2" target="_blank" title="Print as PDF">
                        <i class="fas fa-print"></i> Print PDF
                    </a>

                    <a href="{{ route('manager.manager.inboundorders.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <p><strong>Supplier:</strong> {{ $inboundOrder->supplier->supplier_name ?? 'N/A' }}</p>
                        <p><strong>Expected Date:</strong> {{ $inboundOrder->expected_date->format('d M Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Status:</strong>
                            @php
                                $badgeClass = 'secondary';
                                switch ($inboundOrder->status) {
                                    case 'Pending': $badgeClass = 'info'; break;
                                    case 'Receiving': $badgeClass = 'warning'; break;
                                    case 'Completed': $badgeClass = 'success'; break;
                                }
                            @endphp
                            <span class="badge badge-{{ $badgeClass }}">{{ ucfirst($inboundOrder->status) }}</span>
                        </p>
                        <p><strong>Received Date:</strong> {{ $inboundOrder->received_date ? $inboundOrder->received_date->format('d M Y') : 'N/A' }}</p>
                    </div>
                </div>

                <h6 class="font-weight-bold">Order Details</h6>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Quantity Expected</th>
                                <th>Quantity Received</th>
                            </tr>
                        </thead>
                        <tbody>
                           @forelse($inboundOrder->details as $detail)
                                <tr>
                                    <td>{{ $detail->product->name ?? 'N/A' }}</td>
                                    <td>{{ $detail->product->sku ?? 'N/A' }}</td>
                                    <td>{{ $detail->quantity_expected }}</td>
                                    <td>{{ $detail->quantity_received }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No items found for this order.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($inboundOrder->status != 'Completed')
                    <hr>
                    <h6 class="font-weight-bold mt-4">Receive Items</h6>
                    <p>Enter the actual quantity received for each item. This will update the product stock.</p>
                    <form action="{{ route('manager.manager.inboundorders.update', $inboundOrder->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Expected</th>
                                        <th>Previously Received</th>
                                        <th>Receive Now <span class="text-danger">*</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inboundOrder->details as $index => $detail)
                                        <tr>
                                            <td>{{ $detail->product->name ?? 'N/A' }} ({{ $detail->product->sku ?? 'N/A' }})</td>
                                            <td>{{ $detail->quantity_expected }}</td>
                                            <td>{{ $detail->quantity_received }}</td>
                                            <td>
                                                <input type="hidden" name="items[{{ $index }}][detail_id]" value="{{ $detail->id }}">
                                                <input type="number" name="items[{{ $index }}][quantity_received]"
                                                       class="form-control @error("items.{$index}.quantity_received") is-invalid @enderror"
                                                       value="{{ old("items.{$index}.quantity_received", $detail->quantity_expected - $detail->quantity_received) }}"
                                                       min="0"
                                                       max="{{ $detail->quantity_expected - $detail->quantity_received }}"
                                                       required>
                                                @error("items.{$index}.quantity_received")
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="btn btn-success mt-2">Update Received Quantities & Update Stock</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
        <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
