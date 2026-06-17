@extends('layouts.admin')

@section('title', 'Szczegóły danych kontaktowych')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">{{ $contactDetail->email }}</h4>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.contact-details.edit', ['id' => $contactDetail->id]) }}" class="btn btn-primary">Edytuj</a>
                <a href="{{ route('admin.contact-details.deactivate', ['id' => $contactDetail->id]) }}"
                   class="btn btn-danger"
                   onclick="return confirm('Czy na pewno chcesz dezaktywować te dane kontaktowe?')">
                    Dezaktywuj
                </a>
                <a href="{{ route('admin.contact-details.index') }}" class="btn btn-secondary">Powrót</a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3"><strong>Telefon:</strong><br>{{ $contactDetail->phone }}</div>
                <div class="mb-3"><strong>Email:</strong><br>{{ $contactDetail->email }}</div>
                <div class="mb-3"><strong>Adres:</strong><br>{{ $contactDetail->address }}</div>
                <div class="mb-3">
                    <strong>Status:</strong><br>
                    @if($contactDetail->is_active)
                        <span class="badge bg-success">Aktywne</span>
                    @else
                        <span class="badge bg-danger">Nieaktywne</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3"><strong>Instagram:</strong><br>{{ $contactDetail->instagram_url ?: 'Brak' }}</div>
                <div class="mb-3"><strong>Facebook:</strong><br>{{ $contactDetail->facebook_url ?: 'Brak' }}</div>
                <div class="mb-3"><strong>TikTok:</strong><br>{{ $contactDetail->tiktok_url ?: 'Brak' }}</div>
                <div class="mb-3"><strong>Google Maps:</strong><br>{{ $contactDetail->google_maps_url ?: 'Brak' }}</div>
            </div>
        </div>

        <hr>

        <strong>Godziny otwarcia:</strong>
        <p class="mt-2 mb-0">{{ $contactDetail->opening_hours }}</p>

    </div>
</div>

@endsection
