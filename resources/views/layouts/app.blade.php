<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">


    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('icons/todo-bootstrap-pwa-icon.svg') }}">
    <meta name="theme-color" content="#7952B3">

    <title>Todo App - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield("custom _styles")
</head>
<body>
    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mb-0 rounded-0" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session()->has('fail'))
        <div class="alert alert-danger alert-dismissible fade show mb-0 rounded-0" role="alert">
            {{ session('fail') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @include('layouts.partials._navbar')
    <div class="container py-5">
        @yield('content')
    </div>
    @yield("custom_scripts")

    <script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js');
        });
    }
    </script>
</body>
</html>