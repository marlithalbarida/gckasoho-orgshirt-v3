@php($hideSidebar = true)
@extends('layouts.sneat')

@section('title', 'OrgShirt — Sign In')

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
                    <h2 class="text-white fw-bold mb-2">Select, order, and track your org shirt.</h2>
                    <p class="text-white-50 mb-4">
                        Every order is linked to your student account so administrators and treasurers can verify payments right away.
                    </p>
                    <div class="d-grid gap-2">
                        <div class="auth-perk">1. Sign in with your username and password</div>
                        <div class="auth-perk">2. Upload GCash receipts or record cash payments</div>
                        <div class="auth-perk">3. Track balances, status, and verification remarks</div>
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
                <h4 class="mb-1 fw-semibold">Welcome Back!</h4>
                <p class="text-muted mb-4">Sign in using your username or registered email address.</p>

                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label for="login" class="form-label">Username or Email</label>
                        <input
                            id="login"
                            class="form-control"
                            type="text"
                            name="login"
                            value="{{ old('login') }}"
                            placeholder="Enter your username or email"
                            autocomplete="off"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input
                                id="password"
                                class="form-control"
                                type="password"
                                name="password"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="btn btn-outline-secondary" id="togglePwBtn" onclick="togglePw()">Show</button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot Password?</a>
                    </div>

                    <button class="btn btn-primary w-100" type="submit">Log In to Portal</button>
                </form>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center small">
                    <span>New student? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Create Account</a></span>
                    <a href="{{ route('order.create') }}" class="fw-semibold text-decoration-none">Order Portal</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePw() {
        const input = document.getElementById('password');
        const btn = document.getElementById('togglePwBtn');
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.textContent = isHidden ? 'Hide' : 'Show';
    }
</script>
@endpush