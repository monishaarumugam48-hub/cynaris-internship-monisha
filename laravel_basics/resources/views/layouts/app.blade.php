<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Laravel Basics') | {{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>

    {{-- @include: pulls in a small reusable file --}}
    @include('partials.navbar')

    <main class="container">
        <div class="section-header">
            <p class="subtitle">WEEK 3 · DAY 2</p>
            <h1>@yield('heading')</h1>
        </div>

                @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        {{-- @yield: the place where each page puts its content --}}
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/theme.js') }}"></script>
</body>

</html>