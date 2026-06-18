@extends('layouts.public')

@section('title', 'Oferta | Lash&Brow Atelier')

@section('content')
    <section class="public-offer-page">
        <h1 class="public-section-title">Oferta</h1>

        @if($serviceCategories->isEmpty() && $servicesWithoutCategory->isEmpty())
            <div class="public-empty-state">
                <h2>Oferta jest w przygotowaniu</h2>
                <p>
                    Aktualnie trwają prace nad uzupełnieniem usług w systemie CMS.
                </p>
            </div>
        @else
            @foreach($serviceCategories as $category)
                @if($category->services->isNotEmpty())
                    <div class="public-offer-category">
                        <h2>{{ $category->name }}</h2>

                        @if($category->description)
                            <p>{{ $category->description }}</p>
                        @endif
                    </div>

                    <div class="public-offer-grid">
                        @foreach($category->services as $service)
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
                @endif
            @endforeach

            @if($servicesWithoutCategory->isNotEmpty())
                <div class="public-offer-category">
                    <h2>Pozostałe usługi</h2>
                </div>

                <div class="public-offer-grid">
                    @foreach($servicesWithoutCategory as $service)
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
            @endif

            <div class="text-center mt-5">
                <a href="/contact" class="public-cta">
                    Umów się na wizytę
                </a>
            </div>
        @endif
    </section>
@endsection
