<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — PTO Stores</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
</head>
<body class="auth-body">
    <a href="{{ route('home') }}" class="auth-logo">PTO<span>Stores</span></a>
    @yield('content')
    <p style="margin-top:2rem;font-size:0.75rem;color:var(--color-text-muted)">
        &copy; {{ date('Y') }} PTO Stores. All rights reserved.
    </p>
</body>
</html>
