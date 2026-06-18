@extends('layouts.public')

@section('title', 'Lash&Brow Atelier')

@section('content')
    <section class="public-home-hero">
        <div class="public-home-hero-card">
            <h1>Zadbaj o piękno swojego spojrzenia</h1>
            <p>
                Elegancki salon beauty oferujący stylizację rzęs, brwi oraz usługi dopasowane do indywidualnych potrzeb klientek.
            </p>

            <a href="/offer" class="public-cta">
                Zobacz ofertę
            </a>
        </div>
    </section>

    <section class="public-home-about">
        <h2>Kilka słów o Atelier</h2>

        <p>
            W Lash&Brow Atelier wierzymy, że piękno tkwi w detalach — w subtelnym spojrzeniu,
            naturalnie podkreślonych brwiach i spokojnej atmosferze podczas wizyty.
        </p>

        <p>
            Naszym celem jest tworzenie stylizacji, które podkreślają naturalną urodę,
            dodają pewności siebie i pozwalają poczuć się wyjątkowo każdego dnia.
        </p>
    </section>

    <section class="public-home-services">
        <h2>Wybrane usługi</h2>

        @if($featuredServices->isEmpty())
            <div class="public-empty-state">
                <h3>Oferta jest w przygotowaniu</h3>
                <p>Usługi zostaną wkrótce uzupełnione w panelu CMS.</p>
            </div>
        @else
            <div class="public-home-services-grid">
                @foreach($featuredServices as $service)
                    <article class="public-offer-card">
                        <h3>{{ $service->name }}</h3>

                        @if($service->description)
                            <p>{{ $service->description }}</p>
                        @endif

                        <div class="public-offer-meta">
                            @if(!is_null($service->price))
                                <span>{{ number_format($service->price, 0, ',', ' ') }} zł</span>
                            @endif

                            @if(!is_null($service->duration_minutes))
                                <small>{{ $service->duration_minutes }} min</small>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="/offer" class="public-cta">
                    Zobacz pełną ofertę
                </a>
            </div>
        @endif
    </section>

    <section class="public-home-reviews">
        <h2>Opinie klientek</h2>

        <div class="public-review-grid">
            <article class="public-review-card">
                <p>
                    „Profesjonalna obsługa, piękny efekt i bardzo przyjemna atmosfera.”
                </p>
                <strong>Klientka Atelier</strong>
            </article>

            <article class="public-review-card">
                <p>
                    „Stylizacja wykonana bardzo dokładnie, efekt utrzymał się naprawdę długo.”
                </p>
                <strong>Klientka Atelier</strong>
            </article>

            <article class="public-review-card">
                <p>
                    „Miejsce, do którego chce się wracać. Wszystko dopracowane w detalach.”
                </p>
                <strong>Klientka Atelier</strong>
            </article>
        </div>
    </section>

    <section class="public-home-final-cta">
        <h2>Gotowa na nową stylizację?</h2>
        <p>
            Skontaktuj się z nami i wybierz termin wizyty.
        </p>

        <a href="/contact" class="public-cta">
            Umów się na wizytę
        </a>
    </section>
@endsection
