@extends('layouts.admin')

@section('title', 'Aktualności')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Aktualności</h2>

        <a href="{{ route('admin.news.create') }}"
           class="btn btn-success">
            Dodaj aktualność
        </a>
    </div>

    <form method="GET" action="{{ route('admin.news.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ $search }}"
                   placeholder="Szukaj po tytule lub treści">
            <button type="submit" class="btn btn-primary">Szukaj</button>
            <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">Wyczyść</a>
        </div>
    </form>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>Tytuł</th>
                <th>Opublikowana</th>
                <th>Status</th>
                <th>Data utworzenia</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($news as $newsItem)
                <tr>
                    <td>{{ $newsItem->title }}</td>
                    <td>{{ $newsItem->is_published ? 'Tak' : 'Nie' }}</td>
                    <td>{{ $newsItem->is_active ? 'Aktywna' : 'Nieaktywna' }}</td>
                    <td>{{ $newsItem->created_at }}</td>
                    <td>
                        <a href="{{ route('admin.news.details', ['id' => $newsItem->id]) }}"
                           class="btn btn-info">Szczegóły</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Brak aktywnych aktualności.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
