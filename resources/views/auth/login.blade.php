@extends('layouts.auth')
@section('title', 'Sign In')

@section('content')
<div class="auth-card">
    <h1 class="auth-title">Welcome back</h1>
    <p class="auth-subtitle">Sign in to your PTO Stores account</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-input"
                   value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
            @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-input"
                   placeholder="••••••••" required>
            @error('password')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="flex items-center justify-between mb-6">
            <label class="filter-item" style="gap:var(--sp-2)">
                <input type="checkbox" name="remember" style="accent-color:var(--color-navy)">
                <span class="text-sm">Remember me</span>
            </label>
            <a href="#" class="text-sm text-accent">Forgot password?</a>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg">Sign In</button>
    </form>

    <div class="auth-footer">
        Don't have an account? <a href="{{ route('register') }}">Create one free</a>
    </div>
</div>
@endsection
