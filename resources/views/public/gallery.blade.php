@extends('layouts.public')

@section('title', 'Galeria | Lash&Brow Atelier')

@section('content')
    <section class="public-gallery-page">
        <h1 class="public-section-title">Galeria</h1>

        @if($galleryItems->isEmpty())
            <div class="public-empty-state">
                <h2>Galeria jest w przygotowaniu</h2>
                <p>
                    Zdjęcia zostaną dodane wkrótce.
                </p>
            </div>
        @else
            <div class="public-gallery-grid">
                @foreach($galleryItems as $item)
                    <article class="public-gallery-card">

                        <img
                            src="{{ asset($item->image_path) }}"
                            alt="{{ $item->title }}"
                            class="public-gallery-image">

                        <div class="public-gallery-content">
                            <h2>{{ $item->title }}</h2>

                            @if($item->description)
                                <p>{{ $item->description }}</p>
                            @endif
                        </div>

                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
