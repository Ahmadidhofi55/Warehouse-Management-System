@extends('layouts.auth')
@section('log', 'Login - Warehouse Management System')
@section('content')
<div class="container-fluid">
    <div class="row login-container">
        <div class="col-lg-7 d-none d-lg-flex info-panel">
            <div class="info-content">
                <h1>Your Warehouse, Optimized.</h1>
                <p>Efficient, reliable, and integrated warehouse management system.</p>
            </div>
        </div>

        <div class="col-lg-5 col-12 form-section">
            <div class="login-box">

                <h2 class="mb-2">Welcome Back!</h2>
                <p class="text-muted mb-4">Please enter to continue. </p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3 input-wrapper">
                        <i class="bi bi-person icon"></i>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email Address">
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-3 input-wrapper">
                        <i class="bi bi-lock icon"></i>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Password">
                        @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                {{ __('Remember Me') }}
                            </label>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-login">
                            {{ __('LOGIN') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
