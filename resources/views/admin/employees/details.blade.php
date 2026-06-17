@extends('layouts.admin')

@section('title', 'Szczegóły pracownika')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">
                {{ $employee->first_name }} {{ $employee->last_name }}
            </h4>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.employees.edit', ['id' => $employee->id]) }}"
                   class="btn btn-primary">
                    Edytuj
                </a>

                <a href="{{ route('admin.employees.deactivate', ['id' => $employee->id]) }}"
                   class="btn btn-danger"
                   onclick="return confirm('Czy na pewno chcesz dezaktywować tego pracownika?')">
                    Dezaktywuj
                </a>

                <a href="{{ route('admin.employees.index') }}"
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
                    <strong>Email:</strong><br>
                    {{ $employee->email }}
                </div>

                <div class="mb-3">
                    <strong>Telefon:</strong><br>
                    {{ $employee->phone_number }}
                </div>

                <div class="mb-3">
                    <strong>Stanowisko:</strong><br>
                    {{ $employee->position }}
                </div>

                <div class="mb-3">
                    <strong>Status:</strong><br>

                    @if($employee->is_active)
                        <span class="badge bg-success">Aktywny</span>
                    @else
                        <span class="badge bg-danger">Nieaktywny</span>
                    @endif
                </div>

            </div>

            <div class="col-md-6">
                <strong>Opis:</strong>

                <p class="mt-2">
                    {{ $employee->description }}
                </p>
            </div>
        </div>

        <hr>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Przypisane usługi</h5>

            <a href="{{ route('admin.employee-services.create', ['employee_id' => $employee->id]) }}"
               class="btn btn-success btn-sm">
                Przypisz usługę
            </a>
        </div>

        @if($employee->employeeServices->count())

            <ul class="list-group">

                @foreach($employee->employeeServices as $employeeService)

                    <li class="list-group-item d-flex justify-content-between align-items-center">

                        <div>
                            <strong>{{ $employeeService->service->name }}</strong>

                            <span class="text-muted ms-2">
                                {{ number_format($employeeService->service->price, 2) }} zł
                            </span>

                            @if($employeeService->notes)
                                <div class="small text-muted">
                                    {{ $employeeService->notes }}
                                </div>
                            @endif
                        </div>

                        <a href="{{ route('admin.employee-services.details', ['id' => $employeeService->id]) }}"
                           class="btn btn-outline-primary btn-sm">
                            Szczegóły
                        </a>

                    </li>

                @endforeach

            </ul>

        @else

            <div class="alert alert-warning mb-0">
                Brak przypisanych usług.
            </div>

        @endif

    </div>
</div>

@endsection
