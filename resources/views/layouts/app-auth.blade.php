<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Magyar Bor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    @vite(['resources/scss/styles.scss', 'resources/js/main.js'])
</head>

<body class="@yield('body-class')">
    @include('shared.header-auth')

    <main>
        @if (Auth::check() && Auth::user()->role === 'superadmin')
            @include('shared.navbar-admin')
        @else
            @include('shared.navbar')
        @endif

        @include('shared.content-wrapper', [
            'title' => view()->yieldContent('title'),
            'content' => view()->yieldContent('content'),
        ])
    </main>


    @include('shared.footer')

    @yield('scripts')
</body>

</html>
