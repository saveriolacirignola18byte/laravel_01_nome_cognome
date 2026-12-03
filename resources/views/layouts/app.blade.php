<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titolo') - Laravel 01</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('homepage') }}">Laravel 01</a>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('homepage') }}">Homepage</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pagina1') }}">Pagina 1</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('pagina2') }}">Pagina 2</a></li>
            </ul>
        </div>
    </nav>

    <main class="container py-4">
        @yield('contenuto')
    </main>

    <footer class="container text-center py-4">
        <p class="mb-0">© Laravel 01</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>