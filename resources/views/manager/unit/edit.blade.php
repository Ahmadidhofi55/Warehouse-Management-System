@extends('layouts.manager')

@section('title', 'Edit Unit: ' . $unit->name)

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Unit</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Unit Details</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('manager.units.update', $unit->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('manager.unit.form', ['submitButtonText' => 'Update Unit', 'unit' => $unit])
            </form>
        </div>
    </div>
</div>
<script src="/vendor/jquery/jquery.min.js"></script>
@endsection
