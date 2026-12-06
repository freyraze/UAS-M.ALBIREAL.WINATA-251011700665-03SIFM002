<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Rental Kamera</title>
    {{-- Bootstrap lokal (tanpa CDN) --}}
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dky.css') }}">
</head>
<body>
    @include('Partials.header')

    @hasSection('band')
    <div class="page-band"><div class="container">@yield('band')</div></div>
    @endif

    <main class="container py-5">
        @include('Partials.alert')
        @yield('content')
    </main>

    @include('Partials.footer')

    <script>
        // Menu hamburger (layar kecil), tanpa jQuery
        document.querySelector('.navbar-toggler').addEventListener('click', function () {
            document.getElementById('menu').classList.toggle('show');
        });
    </script>
</body>
</html>
