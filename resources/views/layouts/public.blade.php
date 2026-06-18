<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lash&Brow Atelier')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/atelier.css') }}" rel="stylesheet">
</head>

<body class="public-body">
    <div class="public-page">
        <header class="public-header">
            <nav class="navbar navbar-expand-lg public-navbar">
                <a href="/" class="public-brand">
                    <div class="public-brand-mark">
                        PT
                    </div>

                    <div>
                        <div class="public-brand-name">Lash&Brow Atelier</div>
                        <div class="public-brand-subtitle">by PT</div>
                    </div>
                </a>

                <button
                    class="navbar-toggler public-menu-button"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#publicNavbar"
                    aria-controls="publicNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse public-menu" id="publicNavbar">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('gallery') ? 'active' : '' }}" href="/gallery">Galeria</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('offer') ? 'active' : '' }}" href="/offer">Oferta</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('news') ? 'active' : '' }}" href="/news">Aktualności</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="/contact">Kontakt</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

        <main class="public-main">
            @yield('content')
        </main>

        <footer class="public-footer">
            <div class="public-footer-grid">
                <div>
                    <h3>Kontakt</h3>

                    @if($publicContactDetail)
                        @if($publicContactDetail->address)
                            <p>📍 {{ $publicContactDetail->address }}</p>
                        @endif

                        @if($publicContactDetail->phone)
                            <p>📞 {{ $publicContactDetail->phone }}</p>
                        @endif

                        @if($publicContactDetail->email)
                            <p>✉️ {{ $publicContactDetail->email }}</p>
                        @endif
                    @else
                        <p>📍 Brak danych adresowych</p>
                        <p>📞 Brak numeru telefonu</p>
                        <p>✉️ Brak adresu e-mail</p>
                    @endif
                </div>

                <div>
                    <h3>Informacje</h3>

                    <p><a href="/offer">Oferta</a></p>

                    @if($publicContactDetail?->opening_hours)
                        <p>🕘 {{ $publicContactDetail->opening_hours }}</p>
                    @else
                        <p>🕘 Godziny otwarcia nie zostały uzupełnione</p>
                    @endif

                    <p><a href="/contact">Rezerwacja wizyty</a></p>
                </div>
            </div>

            <div class="public-footer-bottom">
                @if(
                    $publicContactDetail?->instagram_url ||
                    $publicContactDetail?->facebook_url ||
                    $publicContactDetail?->tiktok_url
                )
                    <div class="public-socials">
                        @if($publicContactDetail?->instagram_url)
                            <a href="{{ $publicContactDetail->instagram_url }}" target="_blank" rel="noopener noreferrer">
                                Instagram
                            </a>
                        @endif

                        @if($publicContactDetail?->facebook_url)
                            <a href="{{ $publicContactDetail->facebook_url }}" target="_blank" rel="noopener noreferrer">
                                Facebook
                            </a>
                        @endif

                        @if($publicContactDetail?->tiktok_url)
                            <a href="{{ $publicContactDetail->tiktok_url }}" target="_blank" rel="noopener noreferrer">
                                TikTok
                            </a>
                        @endif
                    </div>
                @endif

                <p class="mb-0">
                    <strong>Lash&Brow Atelier</strong>
                    <span>by PT</span>
                    © {{ date('Y') }}
                </p>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
