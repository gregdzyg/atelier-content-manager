@extends('layouts.public')

@section('title', 'Kontakt | Lash&Brow Atelier')

@section('content')
    <section class="public-contact-page">
        <h1 class="public-section-title">Kontakt</h1>

        @if(!$contactDetail)
            <div class="public-empty-state">
                <h2>Brak danych kontaktowych</h2>
                <p>Dane kontaktowe zostaną uzupełnione w panelu CMS.</p>
            </div>
        @else
            <div class="public-contact-grid">
                <div class="public-contact-card">
                    <h2>Dane kontaktowe</h2>

                    @if($contactDetail->address)
                        <p>📍 {{ $contactDetail->address }}</p>
                    @endif

                    @if($contactDetail->phone)
                        <p>📞 {{ $contactDetail->phone }}</p>
                    @endif

                    @if($contactDetail->email)
                        <p>✉️ {{ $contactDetail->email }}</p>
                    @endif

                    @if($contactDetail->opening_hours)
                        <p>🕘 {{ $contactDetail->opening_hours }}</p>
                    @endif
                </div>

                <div class="public-contact-card">
                    <h2>Social media</h2>

                    @if($contactDetail->instagram_url)
                        <p>
                            <a href="{{ $contactDetail->instagram_url }}" target="_blank" rel="noopener noreferrer">
                                Instagram
                            </a>
                        </p>
                    @endif

                    @if($contactDetail->facebook_url)
                        <p>
                            <a href="{{ $contactDetail->facebook_url }}" target="_blank" rel="noopener noreferrer">
                                Facebook
                            </a>
                        </p>
                    @endif

                    @if($contactDetail->tiktok_url)
                        <p>
                            <a href="{{ $contactDetail->tiktok_url }}" target="_blank" rel="noopener noreferrer">
                                TikTok
                            </a>
                        </p>
                    @endif

                    @if(
                        !$contactDetail->instagram_url &&
                        !$contactDetail->facebook_url &&
                        !$contactDetail->tiktok_url
                    )
                        <p>Linki społecznościowe nie zostały jeszcze uzupełnione.</p>
                    @endif
                </div>
            </div>

            @if($contactDetail->google_maps_url)
                <div class="public-map-card">
                    <h2>Lokalizacja</h2>

                    <a href="{{ $contactDetail->google_maps_url }}" target="_blank" rel="noopener noreferrer" class="public-cta">
                        Otwórz mapę
                    </a>
                </div>
            @endif
        @endif
    </section>
@endsection
