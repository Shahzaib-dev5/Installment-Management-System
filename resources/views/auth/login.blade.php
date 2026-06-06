@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-body-tertiary p-3">
    <form class="card p-4 shadow-sm" style="width: min(420px, 100%);" method="post" action="{{ route('login.store') }}">
        @csrf
        <h1 class="h4 mb-3">IMS Login</h1>
        @include('partials.flash')
        <label class="form-label">Email</label>
        <input class="form-control mb-3" type="email" name="email" value="{{ old('email', 'admin@ims.test') }}" required>
        <label class="form-label">Password</label>
        <input class="form-control mb-3" type="password" name="password" value="password" required>
        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
        <button class="btn btn-primary w-100">Login</button>
        <a class="btn btn-link w-100 mt-2" href="{{ route('register') }}">Create first admin</a>
    </form>
</div>
@endsection
