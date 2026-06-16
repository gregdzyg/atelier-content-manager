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
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/admin/employees">Pracownicy</a>
            <a href="/admin/service-categories">Kategorie usług</a>
            <a href="/admin/services">Usługi</a>
            <a href="/admin/gallery-items">Galeria</a>
            <a href="/admin/news">Aktualności</a>
            <a href="/admin/contact-details">Kontakt</a>
            <a href="/">Strona publiczna</a>
        </nav>
    </aside>

    <main class="admin-content">
        <div class="admin-topbar">
            <div>
                <h1 class="admin-page-title">@yield('title', 'Panel administracyjny')</h1>
                <p class="admin-page-subtitle">Zarządzanie treściami strony salonu</p>
            </div>
        </div>

        <section class="admin-panel">
            @yield('content')
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
