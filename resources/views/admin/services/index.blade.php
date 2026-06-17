@extends('layouts.admin')

@section('title', 'Usługi')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Usługi</h2>

        <a href="{{ route('admin.services.create') }}"
           class="btn btn-success">
            Dodaj usługę
        </a>
    </div>

    <form method="GET" action="{{ route('admin.services.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ $search }}"
                   placeholder="Szukaj po nazwie, opisie lub kategorii">
            <button type="submit" class="btn btn-primary">Szukaj</button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Wyczyść</a>
        </div>
    </form>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>Nazwa</th>
                <th>Kategoria</th>
                <th>Cena</th>
                <th>Czas</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->category->name ?? 'Brak kategorii' }}</td>
                    <td>{{ $service->price }} zł</td>
                    <td>{{ $service->duration_minutes }} min</td>
                    <td>{{ $service->is_active ? 'Aktywna' : 'Nieaktywna' }}</td>
                    <td>
                        <a href="{{ route('admin.services.details', ['id' => $service->id]) }}"
                           class="btn btn-info">Szczegóły</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Brak aktywnych usług.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
