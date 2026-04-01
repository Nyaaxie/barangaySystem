@extends('layouts.guest')
@section('title', 'Register')

@section('content')
<div class="form-header">
    <h1>Create an account</h1>
    <p>Already have an account? <a href="{{ route('login') }}">Sign in here</a></p>
</div>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group">
        <label class="form-label" for="name">Full Name</label>
        <input
            id="name"
            type="text"
            name="name"
            class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
            value="{{ old('name') }}"
            required autofocus autocomplete="name"
            placeholder="Juan dela Cruz"
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group">
        <label class="form-label" for="email">Email Address</label>
        <input
            id="email"
            type="email"
            name="email"
            class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
            value="{{ old('email') }}"
            required autocomplete="username"
            placeholder="you@example.com"
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                required autocomplete="new-password"
                placeholder="••••••••"
            >
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password_confirmation">Confirm Password</label>
            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-control"
                required autocomplete="new-password"
                placeholder="••••••••"
            >
        </div>
    </div>

    <div style="margin-bottom: 20px; padding: 12px 14px; background: #f0f4f9; border-radius: 8px; font-size: 12.5px; color: #64748b; line-height: 1.6;">
        After registering, please visit the barangay hall so staff can link your account to your resident record.
    </div>

    <button type="submit" class="btn-primary">Create Account</button>
</form>
@endsection