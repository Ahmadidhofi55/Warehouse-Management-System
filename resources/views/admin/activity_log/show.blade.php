@extends('layouts.admin')
@section('title', 'Activity Log Detail - Warehouse Management System')
@section('content')
    <link rel="stylesheet" href="/css/highlight.css">
    <style>
        pre code.json {
            border-radius: 5px;
            padding: 1em;
            white-space: pre-wrap;
            word-break: break-all;
            background-color: #f8f9fa;
            border: 1px solid #e3e6f0;

        }
    </style>
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Activity Log Detail #{{ $activityLog->id }}</h1>
        <p class="mb-4">Complete details of activity log entries.</p>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Log Entry Details</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <p><strong>Log ID:</strong> {{ $activityLog->id ?? 'N/A' }}</p>
                        <p><strong>Timestamp:</strong>
                            {{ $activityLog->created_at ? $activityLog->created_at->format('d M Y, H:i:s T') : 'N/A' }}</p>
                        <p>
                            <strong>User:</strong>
                            {{ $activityLog->user ? $activityLog->user->name : 'System' }}
                            {{ $activityLog->user ? '(' . $activityLog->user->email . ')' : '' }}
                        </p>
                        <p><strong>Action:</strong> {{ $activityLog->action ?? 'N/A' }}</p>
                    </div>
                </div>
                @if ($activityLog->old_data || $activityLog->new_data)
                    <hr>
                    <div class="row">
                        @if ($activityLog->old_data)
                            <div class="col-md-6">
                                <h5>Old Data:</h5>
                                <pre><code class="json">{{ json_encode($activityLog->old_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                            </div>
                        @endif
                        @if ($activityLog->new_data)
                            <div class="col-md-6">
                                <h5>New Data:</h5>
                                <pre><code class="json">{{ json_encode($activityLog->new_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</code></pre>
                            </div>
                        @endif
                    </div>
                @endif
                <hr>
                <a href="{{ route('admin.activitylog.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Log List
                </a>
                <form action="{{ route('admin.activitylog.delete', $activityLog->id) }}" method="POST"
                    class="d-inline ml-2"
                    onsubmit="return confirm('Are you sure you want to delete this activity log entry? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Delete Log
                    </button>
                </form>
            </div>
        </div>
    </div>
    <script src="/js/highlight.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', (event) => {
            hljs.highlightAll();
        });
    </script>
@endsection
