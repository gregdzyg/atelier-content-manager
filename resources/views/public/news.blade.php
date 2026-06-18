@extends('layouts.public')

@section('title', 'Aktualności | Lash&Brow Atelier')

@section('content')
    <section class="public-news-page">
        <h1 class="public-section-title">Aktualności</h1>

        @if($news->isEmpty())
            <div class="public-empty-state">
                <h2>Brak aktualności</h2>
                <p>Aktualności zostaną wkrótce uzupełnione w panelu CMS.</p>
            </div>
        @else
            <div class="public-news-grid">
                @foreach($news as $item)
                    <article class="public-news-card">
                        <h2>{{ $item->title }}</h2>

                        @if($item->created_at)
                            <span class="public-news-date">
                                {{ $item->created_at->format('d.m.Y') }}
                            </span>
                        @endif

                        @if($item->content)
                            <p>{{ $item->content }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
