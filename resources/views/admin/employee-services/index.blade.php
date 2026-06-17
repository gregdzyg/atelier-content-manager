@extends('layouts.admin')

@section('title', 'Przypisania usług')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Przypisania usług</h2>

        <a href="{{ route('admin.employee-services.create') }}"
           class="btn btn-success">
            Dodaj przypisanie
        </a>
    </div>

    <form method="GET" action="{{ route('admin.employee-services.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ $search }}"
                   placeholder="Szukaj po pracowniku, usłudze lub notatce">
            <button type="submit" class="btn btn-primary">Szukaj</button>
            <a href="{{ route('admin.employee-services.index') }}" class="btn btn-secondary">Wyczyść</a>
        </div>
    </form>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>Pracownik</th>
                <th>Usługa</th>
                <th>Notatki</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employeeServices as $employeeService)
                <tr>
                    <td>{{ $employeeService->employee->first_name }} {{ $employeeService->employee->last_name }}</td>
                    <td>{{ $employeeService->service->name }}</td>
                    <td>{{ $employeeService->notes ?: 'Brak' }}</td>
                    <td>{{ $employeeService->is_active ? 'Aktywne' : 'Nieaktywne' }}</td>
                    <td>
                        <a href="{{ route('admin.employee-services.details', ['id' => $employeeService->id]) }}"
                           class="btn btn-info">Szczegóły</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Brak aktywnych przypisań usług.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
