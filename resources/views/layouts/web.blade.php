<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Beheer42">
    <title>Beheer42 - @hasSection('title') @yield('title') - @endif</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100" data-bs-theme="dark">
@include('partials.header')
<main id="main-content" class="flex-grow-1">
    @yield('content')
</main>
@include('partials.footer')
</body>
</html>
