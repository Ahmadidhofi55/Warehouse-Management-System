@extends('layouts.admin')
@section('title', 'Create New Outbound Order - Warehouse Management System')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Create New Outbound Order</h1>
        <p class="mb-4">Fill the form below to create a new outbound order (Sales Order).</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> There were some problems with your input.<br><br>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.outboundorders.store') }}" method="POST">
            @csrf
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Order Details</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="order_number">Order Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('order_number') is-invalid @enderror" id="order_number" name="order_number" value="{{ old('order_number', $orderNumber) }}" required>
                                @error('order_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="customer_id">Customer <span class="text-danger">*</span></label>
                                <select class="form-control @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                                    <option value="">-- Select Customer --</option>
                                    @foreach($customers as $customer)
                                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->customer_name }}</option>
                                    @endforeach
                                </select>
                                @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="order_date">Order Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('order_date') is-invalid @enderror" id="order_date" name="order_date" value="{{ old('order_date', date('Y-m-d')) }}" required>
                                @error('order_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Order Items (Select products with available stock)</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="items-table">
                            <thead>
                                <tr>
                                    <th>Product <span class="text-danger">*</span></th>
                                    <th>Quantity Ordered <span class="text-danger">*</span></th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Initial row for items --}}
                                @php $oldItems = old('items', [[]]); @endphp
                                @foreach($oldItems as $index => $oldItem)
                                <tr>
                                    <td>
                                        <select name="items[{{ $index }}][product_id]" class="form-control product-select @error("items.{$index}.product_id") is-invalid @enderror" required>
                                            <option value="">-- Select Product (Stock > 0) --</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ (old("items.{$index}.product_id") ?? $oldItem['product_id'] ?? '') == $product->id ? 'selected' : '' }}>{{ $product->name }} (SKU: {{ $product->sku }}) - Stock: {{ $product->stock_quantity }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $index }}][quantity_ordered]" class="form-control @error("items.{$index}.quantity_ordered") is-invalid @enderror" placeholder="e.g., 10" min="1" value="{{ old("items.{$index}.quantity_ordered", $oldItem['quantity_ordered'] ?? '') }}" required>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm remove-row-btn {{ count($oldItems) == 1 ? 'd-none' : '' }}"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <button type="button" id="add-item-btn" class="btn btn-secondary btn-sm mt-2"><i class="fas fa-plus"></i> Add Another Item</button>
                </div>
                <div class="card-footer text-right">
                    <a href="{{ route('admin.outboundorders.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Order</button>
                </div>
            </div>
        </form>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemIndex = {{ count($oldItems) }};
            const productOptions = `@foreach($products as $product)<option value="{{ $product->id }}">{{ $product->name }} (SKU: {{ $product->sku }}) - Stock: {{ $product->stock_quantity }}</option>@endforeach`;

            function updateRemoveButtons() {
                const removeButtons = document.querySelectorAll('#items-table .remove-row-btn');
                removeButtons.forEach(btn => btn.classList.add('d-none'));
                if (removeButtons.length > 1) {
                    removeButtons.forEach(btn => btn.classList.remove('d-none'));
                }
            }

            document.getElementById('add-item-btn').addEventListener('click', function() {
                let tableBody = document.querySelector('#items-table tbody');
                let newRow = tableBody.insertRow();
                newRow.innerHTML = `
                    <td>
                        <select name="items[${itemIndex}][product_id]" class="form-control product-select" required>
                            <option value="">-- Select Product (Stock > 0) --</option>
                            ${productOptions}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="items[${itemIndex}][quantity_ordered]" class="form-control" placeholder="e.g., 10" min="1" required>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm remove-row-btn"><i class="fas fa-trash"></i></button>
                    </td>
                `;
                itemIndex++;
                updateRemoveButtons();
            });

            document.querySelector('#items-table').addEventListener('click', function(e) {
                if (e.target && e.target.closest('.remove-row-btn')) {
                    let rowToRemove = e.target.closest('tr');
                    if (document.querySelectorAll('#items-table tbody tr').length > 1) {
                        rowToRemove.parentNode.removeChild(rowToRemove);
                        updateRemoveButtons();
                    } else {
                        alert('You must have at least one item in the order.');
                    }
                }
            });

            updateRemoveButtons();
        });
    </script>
@endsection
