<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — PTO Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-body">
<div class="admin-layout">

    @include('components.admin.sidebar')

    <div class="admin-main">
        <header class="admin-topbar">
            <h1 class="admin-page-title">@yield('page_title', 'Dashboard')</h1>
            <div class="admin-topbar-actions">
                @yield('topbar_actions')
                <div class="navbar-dropdown">
                    <div class="navbar-dropdown-trigger" style="color:var(--color-text-secondary)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        {{ auth()->user()->name }}
                    </div>
                    <div class="navbar-dropdown-menu">
                        <a href="{{ route('home') }}">View Store</a>
                        <div class="navbar-dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Sign Out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div style="padding:1rem 2rem 0">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div style="padding:1rem 2rem 0">
                <div class="alert alert-error">{{ session('error') }}</div>
            </div>
        @endif

        <div class="admin-content">
            @yield('content')
        </div>
    </div>

</div>
<script src="{{ asset('assets/js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
