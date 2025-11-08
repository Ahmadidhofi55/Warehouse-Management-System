@extends('layouts.manager')

@section('title', 'Edit Category: ' . $category->category_name)

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Category</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Category Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('manager.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('manager.category.from', ['submitButtonText' => 'Update Category', 'category' => $category])
            </form>
        </div>
    </div>
</div>
<script src="/vendor/jquery/jquery.min.js"></script>
@endsection
