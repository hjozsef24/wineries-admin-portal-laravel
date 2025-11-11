<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Magyar Bor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    @vite(['resources/scss/styles.scss', 'resources/js/main.js'])
</head>

<body class="template--non-authenticated">
    @include('shared.header')

    <main>
        @include('shared.content-wrapper', [
            'content' => view()->yieldContent('content'),
            'title' => null,
        ])
    </main>

    @include('shared.footer')

    @yield('scripts')
</body>

</html>
