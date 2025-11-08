@extends('layouts.staf')

@section('title', 'Manual Stock Adjustment - Staff WMS')

@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Manual Stock Adjustment / Opname</h1>
            <a href="{{ route('staff.productstock.index') }}" class="btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Product Stock List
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
                <h6 class="m-0 font-weight-bold text-primary">Products for Stock Adjustment</h6>
                <span class="float-right text-muted small">Input physical stock below. Only different values will be
                    saved.</span>
            </div>
            <div class="card-body">
                <form action="{{ route('staff.stockopname.adjustStore') }}" method="POST">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" id="searchProductInput" class="form-control bg-light border-0 small"
                                    placeholder="Search product by name or SKU...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="button" id="searchProductBtn">
                                        <i class="fas fa-search fa-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-right">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="selectAllProducts">
                                <label class="form-check-label" for="selectAllProducts">
                                    Select All Products
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="opname_notes">Adjustment Notes (Optional)</label>
                        <textarea class="form-control @error('opname_notes') is-invalid @enderror" id="opname_notes" name="opname_notes"
                            rows="2" placeholder="e.g., Annual stock take, damaged goods adjustment, etc.">{{ old('opname_notes') }}</textarea>
                        @error('opname_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">Select</th>
                                    <th>Product Name</th>
                                    <th>SKU</th>
                                    <th>System Stock</th>
                                    <th>Physical Stock Input</th>
                                    <th>Difference</th>
                                </tr>
                            </thead>
                            <tbody id="productTableBody">
                                @forelse ($products as $product)
                                    <tr data-product-name="{{ strtolower($product->name) }}"
                                        data-product-sku="{{ strtolower($product->sku) }}">
                                        <td class="text-center">
                                            <input type="checkbox" name="product_ids[]" value="{{ $product->id }}"
                                                class="product-checkbox"
                                                data-system-stock="{{ $product->stock_quantity }}">
                                        </td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->sku }}</td>
                                        <td><span
                                                id="system-stock-{{ $product->id }}">{{ $product->stock_quantity }}</span>
                                        </td>
                                        <td>
                                            <input type="number" name="physical_stocks[{{ $product->id }}]"
                                                class="form-control form-control-sm physical-stock-input" min="0"
                                                value="{{ old('physical_stocks.' . $product->id, $product->stock_quantity) }}"
                                                data-product-id="{{ $product->id }}">
                                            @error('physical_stocks.' . $product->id)
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </td>
                                        <td><span id="difference-{{ $product->id }}" class="font-weight-bold">0</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No products found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-center">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    </div>

                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save"></i> Save All Adjustments
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="/vendor/jquery/jquery.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAllCheckbox = document.getElementById('selectAllProducts');
            const productCheckboxes = document.querySelectorAll('.product-checkbox');
            const productTableBody = document.getElementById('productTableBody');
            const searchProductInput = document.getElementById('searchProductInput');
            const searchProductBtn = document.getElementById('searchProductBtn');

            function updateProductRow(checkbox) {
                const row = checkbox.closest('tr');
                const productId = checkbox.value;
                const physicalStockInput = row.querySelector(
                    `.physical-stock-input[data-product-id="${productId}"]`);
                const systemStock = parseInt(checkbox.dataset.systemStock);
                const differenceSpan = document.getElementById(`difference-${productId}`);

                if (checkbox.checked) {
                    physicalStockInput.disabled = false;
                    physicalStockInput.value = physicalStockInput.value || systemStock;
                } else {
                    physicalStockInput.disabled = true;
                    differenceSpan.textContent = '0';
                    differenceSpan.classList.remove('text-danger', 'text-success');
                    differenceSpan.classList.add('text-dark');
                }
                calculateDifference(physicalStockInput);
            }

            function calculateDifference(inputElement) {
                const productId = inputElement.dataset.productId;
                const systemStock = parseInt(document.getElementById(`system-stock-${productId}`).textContent);
                const physicalStock = parseInt(inputElement.value);
                const differenceSpan = document.getElementById(`difference-${productId}`);

                if (!isNaN(physicalStock)) {
                    const difference = physicalStock - systemStock;
                    differenceSpan.textContent = difference;
                    differenceSpan.classList.remove('text-danger', 'text-success', 'text-dark');
                    if (difference > 0) {
                        differenceSpan.classList.add('text-success');
                    } else if (difference < 0) {
                        differenceSpan.classList.add('text-danger');
                    } else {
                        differenceSpan.classList.add('text-dark');
                    }
                } else {
                    differenceSpan.textContent = 'N/A';
                    differenceSpan.classList.remove('text-danger', 'text-success');
                    differenceSpan.classList.add('text-dark');
                }
            }

            selectAllCheckbox.addEventListener('change', function() {
                productCheckboxes.forEach(checkbox => {
                    if (!checkbox.closest('tr').hidden) {
                        checkbox.checked = this.checked;
                        updateProductRow(checkbox);
                    }
                });
            });

            productCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateProductRow(this);
                });
            });

            document.querySelectorAll('.physical-stock-input').forEach(input => {
                input.addEventListener('input', function() {
                    calculateDifference(this);
                });
                if (input.value !== '') {
                    calculateDifference(input);
                }
            });

            function filterProducts() {
                const searchTerm = searchProductInput.value.toLowerCase();
                const rows = productTableBody.querySelectorAll('tr');

                rows.forEach(row => {
                    const productName = row.dataset.productName;
                    const productSku = row.dataset.productSku;
                    if (productName.includes(searchTerm) || productSku.includes(searchTerm)) {
                        row.hidden = false;
                    } else {
                        row.hidden = true;
                    }
                });
                if (searchTerm !== '') {
                    selectAllCheckbox.checked = false;
                    rows.forEach(row => {
                        if (row.hidden) {
                            const checkbox = row.querySelector('.product-checkbox');
                            if (checkbox) {
                                checkbox.checked = false;
                                updateProductRow(checkbox);
                            }
                        }
                    });
                }
            }

            searchProductInput.addEventListener('keyup', filterProducts);
            searchProductBtn.addEventListener('click', filterProducts);

            productCheckboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    updateProductRow(checkbox);
                }
            });
        });
    </script>
@endsection
