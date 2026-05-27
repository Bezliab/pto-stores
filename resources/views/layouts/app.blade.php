<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PTO Stores') — Premium Online Store</title>
    <meta name="description" content="@yield('meta_description', 'Shop the best products at PTO Stores. Premium quality, fast delivery across Nigeria.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    @stack('styles')
</head>
<body class="@yield('body_class')">

    @include('components.navbar')

    <main class="main-content">
        @if(session('success'))
            <div class="container" style="padding-top:1rem">
                <div class="alert alert-success">{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="container" style="padding-top:1rem">
                <div class="alert alert-error">{{ session('error') }}</div>
            </div>
        @endif
        @if($errors->any())
            <div class="container" style="padding-top:1rem">
                <div class="alert alert-error">
                    <ul style="margin:0;padding-left:1rem">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('components.footer')

    <script src="{{ asset('assets/js/cart.js') }}"></script>
    @stack('scripts')
</body>
</html>
