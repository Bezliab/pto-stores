@extends('layouts.auth')
@section('title', 'Create Account')

@section('content')
<div class="auth-card">
    <h1 class="auth-title">Create your account</h1>
    <p class="auth-subtitle">Join thousands of shoppers on PTO Stores</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="form-group">
            <label class="form-label" for="name">Full Name</label>
            <input type="text" id="name" name="name" class="form-input"
                   value="{{ old('name') }}" placeholder="John Doe" required>
            @error('name')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="email">Email Address</label>
            <input type="email" id="email" name="email" class="form-input"
                   value="{{ old('email') }}" placeholder="you@example.com" required>
            @error('email')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="form-input"
                   value="{{ old('phone') }}" placeholder="+234 800 000 0000">
        </div>

        <div class="form-group">
            <label class="form-label" for="password">Password</label>
            <input type="password" id="password" name="password" class="form-input"
                   placeholder="Minimum 8 characters" required>
            @error('password')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-input" placeholder="Repeat your password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-full btn-lg">Create Account</button>

        <p class="text-center mt-4" style="font-size:var(--text-xs);color:var(--color-text-muted)">
            By registering you agree to our <a href="#" style="color:var(--color-navy)">Terms of Service</a>
            and <a href="#" style="color:var(--color-navy)">Privacy Policy</a>.
        </p>
    </form>

    <div class="auth-footer">
        Already have an account? <a href="{{ route('login') }}">Sign in</a>
    </div>
</div>
@endsection
