@php($hideSidebar = true)
@extends('layouts.sneat')

@section('title', 'OrgShirt — Reset Password')

@push('styles')
<style>
    .auth-wrapper {
        min-height: calc(100vh - 3rem);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .auth-card {
        width: 100%;
        max-width: 960px;
        overflow: hidden;
        border-radius: 0.75rem;
    }
    .auth-hero {
        background: linear-gradient(155deg, #696cff 0%, #5f61e6 65%, #4849d4 100%);
        color: #fff;
    }
    .auth-perk {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 0.5rem;
        padding: 0.75rem 0.9rem;
        font-size: 0.875rem;
    }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="card auth-card shadow-sm border-0">
        <div class="row g-0">
            <div class="col-lg-6 auth-hero p-4 p-md-5 d-flex flex-column justify-content-between">
                <div>
                    <span class="badge bg-label-light text-white mb-3">OrgShirt Portal</span>
                    <h2 class="text-white fw-bold mb-2">Set a new password.</h2>
                    <p class="text-white-50 mb-4">
                        Confirm your account email and enter your new password below.
                    </p>
                    <div class="d-grid gap-2">
                        <div class="auth-perk">1. Confirm your registered email</div>
                        <div class="auth-perk">2. Enter and confirm new password</div>
                        <div class="auth-perk">3. Sign in with updated credentials</div>
                    </div>
                </div>
                <small class="text-white-50 mt-4 d-block">
                    Campus Organization T-Shirt Ordering &amp; Payment Management System
                </small>
            </div>

            <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-center bg-white">
                <div class="mb-3">
                    <span class="fw-bold fs-4 text-primary">OrgShirt</span>
                </div>
                <h4 class="mb-1 fw-semibold">Reset Password</h4>
                <p class="text-muted mb-4">Choose a new password for your account.</p>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('password.update') ? route('password.update') : url('/reset-password') }}" autocomplete="off">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input
                            id="email"
                            class="form-control"
                            type="email"
                            name="email"
                            value="{{ old('email', $email ?? request('email')) }}"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input
                            id="password"
                            class="form-control"
                            type="password"
                            name="password"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input
                            id="password_confirmation"
                            class="form-control"
                            type="password"
                            name="password_confirmation"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <button class="btn btn-primary w-100" type="submit">Update Password</button>
                </form>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center small">
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Back to Sign In</a>
                    <a href="{{ route('order.create') }}" class="fw-semibold text-decoration-none">Order Portal</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection