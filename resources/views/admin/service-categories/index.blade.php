@extends('layouts.admin')

@section('title', 'Kategorie usług')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Kategorie usług</h2>

        <a href="{{ route('admin.service-categories.create') }}"
           class="btn btn-success">
            Dodaj kategorię
        </a>
    </div>

    <form method="GET" action="{{ route('admin.service-categories.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ $search }}"
                   placeholder="Szukaj po nazwie lub opisie">
            <button type="submit" class="btn btn-primary">Szukaj</button>
            <a href="{{ route('admin.service-categories.index') }}" class="btn btn-secondary">Wyczyść</a>
        </div>
    </form>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Opis</th>
                <th>Kolejność</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($serviceCategories as $serviceCategory)
                <tr>
                    <td>{{ $serviceCategory->name }}</td>
                    <td>{{ $serviceCategory->description }}</td>
                    <td>{{ $serviceCategory->display_order }}</td>
                    <td>{{ $serviceCategory->is_active ? 'Aktywna' : 'Nieaktywna' }}</td>
                    <td>
                        <a href="{{ route('admin.service-categories.details', ['id' => $serviceCategory->id]) }}"
                           class="btn btn-info">Szczegóły</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Brak aktywnych kategorii usług.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
