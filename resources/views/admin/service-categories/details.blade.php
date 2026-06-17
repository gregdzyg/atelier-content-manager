@extends('layouts.admin')

@section('title', 'Szczegóły kategorii usług')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">{{ $serviceCategory->name }}</h4>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.service-categories.edit', ['id' => $serviceCategory->id]) }}"
                   class="btn btn-primary">
                    Edytuj
                </a>

                <a href="{{ route('admin.service-categories.deactivate', ['id' => $serviceCategory->id]) }}"
                   class="btn btn-danger"
                   onclick="return confirm('Czy na pewno chcesz dezaktywować tę kategorię usług?')">
                    Dezaktywuj
                </a>

                <a href="{{ route('admin.service-categories.index') }}"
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
                    <strong>Kolejność:</strong><br>
                    {{ $serviceCategory->display_order }}
                </div>

                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($serviceCategory->is_active)
                        <span class="badge bg-success">Aktywna</span>
                    @else
                        <span class="badge bg-danger">Nieaktywna</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <strong>Opis:</strong>
                <p class="mt-2">{{ $serviceCategory->description }}</p>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Usługi w kategorii</h5>

        @if($serviceCategory->services->count())
            <ul class="list-group">
                @foreach($serviceCategory->services as $service)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $service->name }}</span>
                        <span>{{ $service->price }} zł</span>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="alert alert-warning mb-0">
                Brak usług w tej kategorii.
            </div>
        @endif

    </div>
</div>

@endsection
