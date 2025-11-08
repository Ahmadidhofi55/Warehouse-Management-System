@extends('layouts.manager')
@section('title', 'Create New Inbound Order - Warehouse Management System')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Create New Inbound Order</h1>
        <p class="mb-4">Fill the form below to create a new inbound order (Purchase Order).</p>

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

        <form action="{{ route('manager.inboundorders.store') }}" method="POST">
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
                                <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                <select class="form-control @error('supplier_id') is-invalid @enderror" id="supplier_id" name="supplier_id" required>
                                    <option value="">-- Select Supplier --</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->supplier_name }}</option>
                                    @endforeach
                                </select>
                                @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="expected_date">Expected Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('expected_date') is-invalid @enderror" id="expected_date" name="expected_date" value="{{ old('expected_date', date('Y-m-d')) }}" required>
                                @error('expected_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Order Items</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="items-table">
                            <thead>
                                <tr>
                                    <th>Product <span class="text-danger">*</span></th>
                                    <th>Quantity Expected <span class="text-danger">*</span></th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $oldItems = old('items', [['product_id' => '', 'quantity_expected' => '']]); @endphp
                                @foreach($oldItems as $index => $oldItem)
                                <tr>
                                    <td>
                                        <select name="items[{{ $index }}][product_id]" class="form-control product-select @error("items.{$index}.product_id") is-invalid @enderror" required>
                                            <option value="">-- Select Product --</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" {{ (old("items.{$index}.product_id") ?? $oldItem['product_id']) == $product->id ? 'selected' : '' }}>{{ $product->name }} ({{ $product->sku }})</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="items[{{ $index }}][quantity_expected]" class="form-control @error("items.{$index}.quantity_expected") is-invalid @enderror" placeholder="e.g., 100" min="1" value="{{ old("items.{$index}.quantity_expected", $oldItem['quantity_expected']) }}" required>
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
                    <a href="{{ route('manager.manager.inboundorders.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Order</button>
                </div>
            </div>
        </form>
    </div>
        <script src="/vendor/jquery/jquery.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemIndex = {{ count($oldItems) }};
            function updateRemoveButtons() {
                const removeButtons = document.querySelectorAll('#items-table .remove-row-btn');
                removeButtons.forEach(btn => btn.classList.add('d-none'));
                if (removeButtons.length > 1) {
                    removeButtons.forEach(btn => btn.classList.remove('d-none'));
                }
            }

            const productOptions = `@foreach($products as $product)<option value="{{ $product->id }}">{{ $product->name }} ({{ $product->sku }})</option>@endforeach`;
            document.getElementById('add-item-btn').addEventListener('click', function() {
                let tableBody = document.querySelector('#items-table tbody');
                let newRow = tableBody.insertRow();
                newRow.innerHTML = `
                    <td>
                        <select name="items[${itemIndex}][product_id]" class="form-control product-select" required>
                            <option value="">-- Select Product --</option>
                            ${productOptions}
                        </select>
                    </td>
                    <td>
                        <input type="number" name="items[${itemIndex}][quantity_expected]" class="form-control" placeholder="e.g., 100" min="1" required>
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
