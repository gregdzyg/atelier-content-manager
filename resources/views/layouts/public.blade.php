<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier Content Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/atelier.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg atelier-navbar">
    <div class="container">
        <a class="navbar-brand atelier-logo" href="/">Lash&Brow Atelier</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Start</a></li>
                <li class="nav-item"><a class="nav-link" href="/about">O salonie</a></li>
                <li class="nav-item"><a class="nav-link" href="/offer">Oferta</a></li>
                <li class="nav-item"><a class="nav-link" href="/employees">Pracownicy</a></li>
                <li class="nav-item"><a class="nav-link" href="/gallery">Galeria</a></li>
                <li class="nav-item"><a class="nav-link" href="/news">Aktualności</a></li>
                <li class="nav-item"><a class="nav-link" href="/contact">Kontakt</a></li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="atelier-footer">
    <div class="container text-center">
        <p class="mb-1">Lash&Brow Atelier by P.T.</p>
        <small>Panel CMS / Projekt Laravel</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
