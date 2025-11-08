@extends('layouts.admin')
@section('title', 'User Profile - Warehouse Management System')

@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">User Profile</h1>
        <div class="row">
            <div class="col-lg-4">
                <div class="card shadow mb-4">
                    <div class="card-body text-center">
                        <img class="img-profile rounded-circle mb-3 shadow-sm" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random&size=200"
                            style="width: 120px; height: 120px; object-fit: cover; border: 3px solid #eaecf4;">
                        <h2 class="h5 text-gray-800 mb-1">{{ $user->name }}</h2>
                        <p class="text-muted small mb-0">{{ $user->email }}</p>
                        <p class="text-info small mt-1">Role: <span
                                class="badge badge-info">{{ ucfirst($user->role) }}</span></p>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">

                {{-- Status Messages --}}
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Your profile information has been successfully updated.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Your password has been successfully updated.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if ($errors->updatePassword->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        There was an error updating your password. Please check your inputs.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @if (
                    $errors->default->any() &&
                        !($errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation')))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        There was an error updating your profile information. Please check your inputs.
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif


                {{-- Navigation Tabs / Pills --}}
                <ul class="nav nav-pills mb-3" id="profileTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="profile-info-tab" data-toggle="tab" href="#profile-info"
                            role="tab" aria-controls="profile-info" aria-selected="true">Profile Information</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="update-password-tab" data-toggle="tab" href="#update-password"
                            role="tab" aria-controls="update-password" aria-selected="false">Update Password</a>
                    </li>
                </ul>

                {{-- Tab Content --}}
                <div class="tab-content" id="profileTabsContent">

                    {{-- Profile Information Card --}}
                    <div class="tab-pane fade show active" id="profile-info" role="tabpanel"
                        aria-labelledby="profile-info-tab">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Your Personal Details</h6>
                            </div>
                            <div class="card-body">
                                <form method="post" action="{{ route('admin.admin.profile.update') }}" class="space-y-6">
                                    @csrf
                                    @method('patch')

                                    <div class="form-group">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                                            id="name" name="name" value="{{ old('name', $user->name) }}" required
                                            autofocus autocomplete="name">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                            id="email" name="email" value="{{ old('email', $user->email) }}" required
                                            autocomplete="email">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                            <div class="mt-2">
                                                <p class="text-sm text-gray-800">
                                                    Your email address is unverified.
                                                    <button form="send-verification"
                                                        class="btn btn-link p-0 m-0 align-baseline">
                                                        Click here to re-send the verification email.
                                                    </button>
                                                </p>

                                                @if (session('status') === 'verification-link-sent')
                                                    <p class="mt-2 font-medium text-sm text-success">
                                                        A new verification link has been sent to your email address.
                                                    </p>
                                                @endif
                                            </div>
                                        @endif
                                    </div>

                                    <div class="form-group">
                                        <label for="role">Role</label>
                                        <input type="text" class="form-control" id="role"
                                            value="{{ ucfirst($user->role) }}" readonly>
                                        <small class="form-text text-muted">Your role cannot be changed from this
                                            page.</small>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Update Password Card --}}
                    <div class="tab-pane fade" id="update-password" role="tabpanel"
                        aria-labelledby="update-password-tab">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Change Your Password</h6>
                            </div>
                            <div class="card-body">
                                <form method="post" action="{{ route('admin.password.update2') }}" class="space-y-6">
                                    @csrf
                                    @method('put')

                                    <div class="form-group">
                                        <label for="current_password">Current Password</label>
                                        <input type="password"
                                            class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                            id="current_password" name="current_password"
                                            autocomplete="current-password">
                                        @error('current_password', 'updatePassword')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="password">New Password</label>
                                        <input type="password"
                                            class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                            id="password" name="password" autocomplete="new-password">
                                        @error('password', 'updatePassword')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="password_confirmation">Confirm New Password</label>
                                        <input type="password"
                                            class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                                            id="password_confirmation" name="password_confirmation"
                                            autocomplete="new-password">
                                        @error('password_confirmation', 'updatePassword')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex align-items-center justify-content-end mt-4">
                                        <button type="submit" class="btn btn-primary">Update Password</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
    <script src="/vendor/jquery/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            @if ($errors->updatePassword->any() || session('status') === 'password-updated')
                $('#profileTabs a[href="#update-password"]').tab('show');
            @elseif ($errors->any() || session('status') === 'profile-updated')
                $('#profileTabs a[href="#profile-info"]').tab('show');
            @endif
        });
    </script>
@endsection
