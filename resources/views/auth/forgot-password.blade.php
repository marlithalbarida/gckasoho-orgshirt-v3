@php($hideSidebar = true)
@extends('layouts.sneat')

@section('title', 'OrgShirt — Forgot Password')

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
                    <h2 class="text-white fw-bold mb-2">Forgot your password?</h2>
                    <p class="text-white-50 mb-4">
                        Enter your registered email or username to continue account recovery.
                    </p>
                    <div class="d-grid gap-2">
                        <div class="auth-perk">1. Enter your registered email or username</div>
                        <div class="auth-perk">2. Continue to password recovery</div>
                        <div class="auth-perk">3. Sign back in to track your order</div>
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
                <h4 class="mb-1 fw-semibold">Forgot Password</h4>
                <p class="text-muted mb-4">Provide your email or username to proceed.</p>

                @if (session('status') || session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('status') ?? session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ \Illuminate\Support\Facades\Route::has('password.email') ? route('password.email') : url('/forgot-password') }}" autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email or Username</label>
                        <input
                            id="email"
                            class="form-control"
                            type="text"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email or username"
                            required
                            autofocus
                        >
                    </div>

                    <button class="btn btn-primary w-100" type="submit">Continue</button>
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