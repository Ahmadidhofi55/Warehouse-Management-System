@extends('layouts.manager')

@section('title', 'Category Details: ' . $category->category_name)

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Category Details</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">{{ $category->category_name }}</h6>
            <div>
                <a href="{{ route('manager.categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <a href="{{ route('manager.categories.index') }}" class="btn btn-secondary btn-sm">Back to List</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <p><strong>Category Name:</strong> {{ $category->category_name }}</p>
                    <p><strong>Created At:</strong> {{ $category->created_at->format('d M Y, H:i') }}</p>
                    <p><strong>Last Updated:</strong> {{ $category->updated_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="/vendor/jquery/jquery.min.js"></script>
@endsection
