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
                        <span class="badge bg-success">
                            Aktywny
                        </span>
                    @else
                        <span class="badge bg-danger">
                            Nieaktywny
                        </span>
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

        <h5 class="mb-3">
            Przypisane usługi
        </h5>

        @if($employee->services->count())

            <ul class="list-group">

                @foreach($employee->services as $service)

                    <li class="list-group-item d-flex justify-content-between">

                        <span>
                            {{ $service->name }}
                        </span>

                        <span>
                            {{ $service->price }} zł
                        </span>

                    </li>

                @endforeach

            </ul>

        @else

            <div class="alert alert-warning mb-0">
                Brak przypisanych usług.
            </div>

        @endif

    </div>
     @if(session('success'))
            <div class='alert alert-success mb-0'>
                {{ session('success') }}
            </div>
        @endif
</div>

@endsection
