@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center bg-body-tertiary p-3">
    <form class="card p-4 shadow-sm" style="width: min(460px, 100%);" method="post" action="{{ route('register.store') }}">
        @csrf
        <h1 class="h4 mb-3">Create Super Admin</h1>
        @include('partials.flash')
        <input class="form-control mb-3" name="name" placeholder="Name" required>
        <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
        <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
        <input class="form-control mb-3" type="password" name="password_confirmation" placeholder="Confirm Password" required>
        <button class="btn btn-primary w-100">Register</button>
    </form>
</div>
@endsection
