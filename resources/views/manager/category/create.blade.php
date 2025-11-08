@extends('layouts.manager')

@section('title', 'Create Category | Warehouse Management System')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Create New Category</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Category Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('manager.categories.store') }}" method="POST">
                @csrf
                @include('manager.category.from', ['submitButtonText' => 'Create Category', 'category' => null])
            </form>
        </div>
    </div>
</div>
<script src="/vendor/jquery/jquery.min.js"></script>
@endsection
