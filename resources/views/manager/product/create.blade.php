@extends('layouts.manager')

@section('title', 'Create Product - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Create New Product</h1>
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Product Details</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('manager.products.store') }}" method="POST">
                    @csrf
                       @include('manager.product.from', ['submitButtonText' => 'Create Product', 'product' => null])
                </form>
            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
@endsection
