@extends('layouts.admin')

@section('title', 'Application Settings - Warehouse Management System')

@section('content')
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Application Settings</h1>

    <div class="row justify-content-center">
        <div class="col-lg-10">

            {{-- Status Messages --}}
            @if (session('status') === 'settings-updated')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Application settings have been successfully updated.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria="true">&times;</span>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Please fix the errors below.
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <form method="post" action="{{ route('admin.settings.update') }}">
                @csrf
                @method('patch')

                @foreach ($settings as $groupName => $groupSettings)
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            {{-- Convert group name to readable format, e.g., "general" to "General" or "appearance" to "Appearance" --}}
                            <h6 class="m-0 font-weight-bold text-primary">{{ ucwords(str_replace('_', ' ', $groupName)) }} Settings</h6>
                        </div>
                        <div class="card-body">
                            @foreach ($groupSettings as $setting)
                                <div class="form-group mb-4">
                                    @php
                                        // Use the accessor to get the dynamically determined type
                                        $type = $setting->determineTypeByKey($setting->setting_key); // Use helper from model
                                        $labelText = ucwords(str_replace(['_', 'feature '], [' ', ''], $setting->setting_key));
                                    @endphp

                                    @if ($type === 'boolean')
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input @error($setting->setting_key) is-invalid @enderror"
                                                id="{{ $setting->setting_key }}" name="{{ $setting->setting_key }}" value="1"
                                                {{ old($setting->setting_key, $setting->value) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="{{ $setting->setting_key }}">{{ $labelText }}</label>
                                            <small class="form-text text-muted">{{ $setting->description }}</small>
                                        </div>
                                    @else
                                        <label for="{{ $setting->setting_key }}">{{ $labelText }}</label>
                                        <small class="form-text text-muted mb-2">{{ $setting->description }}</small>

                                        @if ($type === 'text' || $type === 'email' || $type === 'url')
                                            <input type="{{ $type }}"
                                                class="form-control @error($setting->setting_key) is-invalid @enderror"
                                                id="{{ $setting->setting_key }}" name="{{ $setting->setting_key }}"
                                                value="{{ old($setting->setting_key, $setting->value) }}"
                                                maxlength="255">
                                        @elseif ($type === 'number')
                                            <input type="number"
                                                class="form-control @error($setting->setting_key) is-invalid @enderror"
                                                id="{{ $setting->setting_key }}" name="{{ $setting->setting_key }}"
                                                value="{{ old($setting->setting_key, $setting->value) }}"
                                                min="0">
                                        @elseif ($type === 'textarea')
                                            <textarea class="form-control @error($setting->setting_key) is-invalid @enderror"
                                                id="{{ $setting->setting_key }}" name="{{ $setting->setting_key }}"
                                                rows="3">{{ old($setting->setting_key, $setting->value) }}</textarea>
                                        @else
                                            <p class="text-warning">Unsupported setting type detected for key: {{ $setting->setting_key }}</p>
                                        @endif
                                    @endif

                                    @error($setting->setting_key)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="d-flex align-items-center justify-content-end mt-4 mb-5">
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="/vendor/jquery/jquery.min.js"></script>
@endsection
