@extends('layouts.admin')

@section('title', 'Szczegóły usługi')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">{{ $service->name }}</h4>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.services.edit', ['id' => $service->id]) }}"
                   class="btn btn-primary">
                    Edytuj
                </a>

                <a href="{{ route('admin.services.deactivate', ['id' => $service->id]) }}"
                   class="btn btn-danger"
                   onclick="return confirm('Czy na pewno chcesz dezaktywować tę usługę?')">
                    Dezaktywuj
                </a>

                <a href="{{ route('admin.services.index') }}"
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
                    <strong>Kategoria:</strong><br>
                    {{ $service->category->name }}
                </div>

                <div class="mb-3">
                    <strong>Cena:</strong><br>
                    {{ $service->price }} zł
                </div>

                <div class="mb-3">
                    <strong>Czas trwania:</strong><br>
                    {{ $service->duration_minutes }} min
                </div>

                <div class="mb-3">
                    <strong>Usługa domowa:</strong><br>
                    {{ $service->is_home_service ? 'Tak' : 'Nie' }}
                </div>

                <div class="mb-3">
                    <strong>Dopłata za usługę domową:</strong><br>
                    {{ $service->home_service_extra_price !== null ? $service->home_service_extra_price . ' zł' : 'Brak' }}
                </div>

                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($service->is_active)
                        <span class="badge bg-success">Aktywna</span>
                    @else
                        <span class="badge bg-danger">Nieaktywna</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <strong>Opis:</strong>
                <p class="mt-2">{{ $service->description }}</p>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Pracownicy wykonujący usługę</h5>

        @if($service->employees->count())
            <ul class="list-group">
                @foreach($service->employees as $employee)
                    <li class="list-group-item">
                        {{ $employee->first_name }} {{ $employee->last_name }}
                    </li>
                @endforeach
            </ul>
        @else
            <div class="alert alert-warning mb-0">
                Brak przypisanych pracowników.
            </div>
        @endif

    </div>
</div>

@endsection
