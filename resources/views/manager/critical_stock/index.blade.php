@extends('layouts.manager')
@section('title', 'Critical Stock Products - Warehouse Management System')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Critical Stock Products</h1>
        <p class="mb-4">List of products with stock quantity less than or equal to the minimum limit.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-danger">Products with Critical Stock</h6>
                <a href="{{ route('manager.manager.dashboard') }}" class="btn btn-secondary btn-sm">Back to Dashboard</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>SKU</th>
                                <th>Product Name</th>
                                <th>Current Stock</th>
                                <th>Min Stock Level</th>
                                <th>Max Stock Level</th>
                                <th>Percentage</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($criticalProducts as $product)
                                @php
                                    $currentStock = $product->stock_quantity;
                                    $minStock = $product->min_stock_level;
                                    $maxStock = $product->max_stock_level;
                                    $divisor =
                                        $maxStock && $maxStock > 0
                                            ? $maxStock
                                            : ($minStock + 10 > 0
                                                ? $minStock + 10
                                                : 100);
                                    $divisor = max(1, $divisor);

                                    $percentage = round(($currentStock / $divisor) * 100);

                                    $statusClass = 'text-success';
                                    if ($currentStock <= $minStock) {
                                        $statusClass = 'text-danger';
                                    } elseif ($currentStock <= $minStock * 1.5) {
                                        $statusClass = 'text-warning';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration + ($criticalProducts->currentPage() - 1) * $criticalProducts->perPage() }}
                                    </td>
                                    <td>{{ $product->sku }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td><span class="{{ $statusClass }} font-weight-bold">{{ $currentStock }}</span></td>
                                    <td>{{ $minStock }}</td>
                                    <td>{{ $maxStock ?? 'N/A' }}</td>
                                    <td>
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar @if ($percentage <= 5) bg-danger @elseif($percentage <= 15) bg-warning @else bg-info @endif"
                                                role="progressbar" style="width: {{ $percentage }}%"
                                                aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                                {{ $percentage }}%
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($currentStock <= $minStock)
                                            <span class="badge badge-danger">Critical</span>
                                        @elseif($currentStock <= $minStock * 1.5)
                                            <span class="badge badge-warning">Low</span>
                                        @else
                                            <span class="badge badge-success">Normal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">There are no products with critical stock at the
                                        moment.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-center">
                    {{ $criticalProducts->links() }}
                </div>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
