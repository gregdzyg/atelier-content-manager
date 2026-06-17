@extends('layouts.admin')

@section('title', 'Szczegóły aktualności')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">{{ $newsItem->title }}</h4>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.news.edit', ['id' => $newsItem->id]) }}"
                   class="btn btn-primary">
                    Edytuj
                </a>

                <a href="{{ route('admin.news.deactivate', ['id' => $newsItem->id]) }}"
                   class="btn btn-danger"
                   onclick="return confirm('Czy na pewno chcesz dezaktywować tę aktualność?')">
                    Dezaktywuj
                </a>

                <a href="{{ route('admin.news.index') }}"
                   class="btn btn-secondary">
                    Powrót
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <strong>Ścieżka do zdjęcia:</strong><br>
                    {{ $newsItem->image_path ?: 'Brak' }}
                </div>

                <div class="mb-3">
                    <strong>Opublikowana:</strong><br>
                    {{ $newsItem->is_published ? 'Tak' : 'Nie' }}
                </div>

                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($newsItem->is_active)
                        <span class="badge bg-success">Aktywna</span>
                    @else
                        <span class="badge bg-danger">Nieaktywna</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <strong>Treść:</strong>
                <p class="mt-2">{{ $newsItem->content }}</p>
            </div>
        </div>

    </div>
</div>

@endsection
