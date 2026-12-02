<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sambal Bakar Indonesia')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-layout">

    @include('partials.header')

    <main class="site-content">
        @yield('content')
    </main>

    @include('partials.footer')

</body>
</html>