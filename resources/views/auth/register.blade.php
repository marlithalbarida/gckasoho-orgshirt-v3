@php($hideSidebar = true)
@extends('layouts.sneat')

@section('title', 'OrgShirt — Create Student Account')

@push('styles')
<style>
    .auth-wrapper {
        min-height: calc(100vh - 3rem);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .register-card {
        width: 100%;
        max-width: 620px;
        border-radius: 0.75rem;
    }
</style>
@endpush

@section('content')
<div class="auth-wrapper">
    <div class="card register-card shadow-sm border-0 p-4 p-md-5 bg-white">
        <div class="mb-2">
            <span class="fw-bold fs-4 text-primary">OrgShirt</span>
        </div>
        <h4 class="mb-1 fw-semibold">Create Student Account</h4>
        <p class="text-muted mb-4">Register and choose your preferred t-shirt design.</p>

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input id="username" class="form-control" type="text" name="username" value="{{ old('username') }}" placeholder="e.g. student2" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email Address</label>
                    <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="department" class="form-label">Department</label>
                    <input id="department" class="form-control" type="text" name="department" value="{{ old('department') }}" placeholder="e.g. BSIT">
                </div>
                <div class="col-md-6">
                    <label for="year_level" class="form-label">Year Level</label>
                    <input id="year_level" class="form-control" type="text" name="year_level" value="{{ old('year_level') }}" placeholder="e.g. 3rd Year">
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="section" class="form-label">Section</label>
                    <input id="section" class="form-control" type="text" name="section" value="{{ old('section') }}" placeholder="e.g. 3C">
                </div>
                <div class="col-md-6">
                    <label for="preferred_campaign_id" class="form-label">Preferred T-Shirt Design</label>
                    <select id="preferred_campaign_id" class="form-select" name="preferred_campaign_id">
                        <option value="">-- Select T-Shirt Design --</option>
                        @foreach (($campaigns ?? collect()) as $campaign)
                            <option value="{{ $campaign->id }}" {{ (string) old('preferred_campaign_id') === (string) $campaign->id ? 'selected' : '' }}>
                                {{ $campaign->title }}
                                @if(isset($campaign->price))
                                    (&#8369;{{ number_format((float) $campaign->price, 2) }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" class="form-control" type="password" name="password" required>
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required>
                </div>
            </div>

            <button class="btn btn-primary w-100" type="submit">Register Account</button>
        </form>

        <hr class="my-4">

        <div class="d-flex justify-content-between align-items-center small">
            <span>Already have an account? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Log In</a></span>
            <a href="{{ route('order.create') }}" class="fw-semibold text-decoration-none">Order Portal</a>
        </div>
    </div>
</div>
@endsection