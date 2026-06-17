@extends('layouts.admin')

@section('title', 'Szczegóły przypisania usługi')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">
                {{ $employeeService->employee->first_name }} {{ $employeeService->employee->last_name }}
            </h4>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.employee-services.edit', ['id' => $employeeService->id]) }}"
                   class="btn btn-primary">
                    Edytuj
                </a>

                <a href="{{ route('admin.employee-services.deactivate', ['id' => $employeeService->id]) }}"
                   class="btn btn-danger"
                   onclick="return confirm('Czy na pewno chcesz dezaktywować to przypisanie usługi?')">
                    Dezaktywuj
                </a>

                <a href="{{ route('admin.employee-services.index') }}"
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
                    <strong>Pracownik:</strong><br>
                    {{ $employeeService->employee->first_name }} {{ $employeeService->employee->last_name }}
                </div>

                <div class="mb-3">
                    <strong>Usługa:</strong><br>
                    {{ $employeeService->service->name }}
                </div>

                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($employeeService->is_active)
                        <span class="badge bg-success">Aktywne</span>
                    @else
                        <span class="badge bg-danger">Nieaktywne</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <strong>Notatki:</strong>
                <p class="mt-2">{{ $employeeService->notes ?: 'Brak notatek.' }}</p>
            </div>
        </div>

    </div>
</div>

@endsection
