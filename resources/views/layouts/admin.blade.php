<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier CMS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/atelier.css') }}" rel="stylesheet">
</head>
<body class="admin-body">

<div class="admin-layout">
    <aside class="admin-sidebar">
        <div class="admin-logo">
            Atelier CMS
        </div>

        <nav class="admin-menu">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.employees.index') }}">Pracownicy</a>
            <a href="{{ route('admin.service-categories.index') }}">Kategorie usług</a>
            <a href="{{ route('admin.services.index') }}">Usługi</a>
            <a href="{{ route('admin.employee-services.index') }}">Przypisania usług</a>
            <a href="{{ route('admin.gallery-items.index') }}">Galeria</a>
            <a href="{{ route('admin.news.index') }}">Aktualności</a>
            <a href="{{ route('admin.contact-details.index') }}">Kontakt</a>
            <a href="/">Strona publiczna</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar d-flex justify-content-between align-items-center">
            <div>
                <h1 class="admin-page-title">@yield('title', 'Panel administracyjny')</h1>
                <p class="admin-page-subtitle">Zarządzanie treściami strony salonu</p>
            </div>

         @auth
             <div class="d-flex align-items-center gap-3">
                    <span class="text-muted">
                        Zalogowano jako: <strong>{{ Auth::user()->name }}</strong>
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            Wyloguj
                        </button>
                    </form>
                </div>
         @endauth
        </div>

        <section class="admin-panel">
            @yield('content')
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
