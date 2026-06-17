@extends('layouts.admin')

@section('title', 'Szczegóły elementu galerii')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">{{ $galleryItem->title ?: 'Element galerii' }}</h4>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.gallery-items.edit', ['id' => $galleryItem->id]) }}"
                   class="btn btn-primary">
                    Edytuj
                </a>

                <a href="{{ route('admin.gallery-items.deactivate', ['id' => $galleryItem->id]) }}"
                   class="btn btn-danger"
                   onclick="return confirm('Czy na pewno chcesz dezaktywować ten element galerii?')">
                    Dezaktywuj
                </a>

                <a href="{{ route('admin.gallery-items.index') }}"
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
                    {{ $galleryItem->image_path }}
                </div>

                <div class="mb-3">
                    <strong>Kolejność:</strong><br>
                    {{ $galleryItem->display_order }}
                </div>

                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($galleryItem->is_active)
                        <span class="badge bg-success">Aktywny</span>
                    @else
                        <span class="badge bg-danger">Nieaktywny</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <strong>Opis:</strong>
                <p class="mt-2">{{ $galleryItem->description ?: 'Brak opisu.' }}</p>
            </div>
        </div>

    </div>
</div>

@endsection
