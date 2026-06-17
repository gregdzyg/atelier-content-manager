@extends('layouts.admin')

@section('title', 'Galeria')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Galeria</h2>

        <a href="{{ route('admin.gallery-items.create') }}"
           class="btn btn-success">
            Dodaj element
        </a>
    </div>

    <form method="GET" action="{{ route('admin.gallery-items.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ $search }}"
                   placeholder="Szukaj po tytule, opisie lub ścieżce">
            <button type="submit" class="btn btn-primary">Szukaj</button>
            <a href="{{ route('admin.gallery-items.index') }}" class="btn btn-secondary">Wyczyść</a>
        </div>
    </form>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>Tytuł</th>
                <th>Ścieżka</th>
                <th>Kolejność</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galleryItems as $galleryItem)
                <tr>
                    <td>{{ $galleryItem->title ?: 'Bez tytułu' }}</td>
                    <td>{{ $galleryItem->image_path }}</td>
                    <td>{{ $galleryItem->display_order }}</td>
                    <td>{{ $galleryItem->is_active ? 'Aktywny' : 'Nieaktywny' }}</td>
                    <td>
                        <a href="{{ route('admin.gallery-items.details', ['id' => $galleryItem->id]) }}"
                           class="btn btn-info">Szczegóły</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Brak aktywnych elementów galerii.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
