<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        body { font-family: sans-serif; max-width: 40rem; margin: 2rem auto; padding: 0 1rem; }
        label, input { display: block; }
        input { margin: .25rem 0; padding: .5rem; }
        .mb-3 { margin-bottom: 1rem; }
        .invalid-feedback, .alert-danger { color: #b00020; }
    </style>
</head>
<body>
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif
    @if (session('fail'))
        <p class="alert-danger">{{ session('fail') }}</p>
    @endif
    @yield('content')
</body>
</html>
