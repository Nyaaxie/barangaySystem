@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="form-header">
    <h1>Welcome back</h1>
    <p>Don't have an account? <a href="{{ route('register') }}">Register here</a></p>
</div>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input
            id="email"
            type="email"
            name="email"
            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
            value="{{ old('email') }}"
            required autofocus autocomplete="username"
            placeholder="you@example.com"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <input
            id="password"
            type="password"
            name="password"
            class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
            required autocomplete="current-password"
            placeholder="••••••••"
        >
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:20px;">
        <label style="display:flex; align-items:center; gap:8px; font-size:13px; color:#374151; cursor:pointer;">
            <input type="checkbox" name="remember" style="accent-color:#1a56a0;">
            Remember me
        </label>
        @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}"
               style="font-size:13px; color:#1a56a0; text-decoration:none; font-weight:500;">
                Forgot password?
            </a>
        @endif
    </div>

    <button type="submit" class="btn-primary">Sign In</button>
</form>
@endsection