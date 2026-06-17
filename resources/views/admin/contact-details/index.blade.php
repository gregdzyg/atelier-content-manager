@extends('layouts.admin')

@section('title', 'Kontakt')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Dane kontaktowe</h2>

        <a href="{{ route('admin.contact-details.create') }}"
           class="btn btn-success">
            Dodaj dane
        </a>
    </div>

    <form method="GET" action="{{ route('admin.contact-details.index') }}" class="mb-3">
        <div class="input-group">
            <input type="text"
                   name="search"
                   class="form-control"
                   value="{{ $search }}"
                   placeholder="Szukaj po telefonie, emailu lub adresie">
            <button type="submit" class="btn btn-primary">Szukaj</button>
            <a href="{{ route('admin.contact-details.index') }}" class="btn btn-secondary">Wyczyść</a>
        </div>
    </form>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>Telefon</th>
                <th>Email</th>
                <th>Adres</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contactDetails as $contactDetail)
                <tr>
                    <td>{{ $contactDetail->phone }}</td>
                    <td>{{ $contactDetail->email }}</td>
                    <td>{{ $contactDetail->address }}</td>
                    <td>{{ $contactDetail->is_active ? 'Aktywne' : 'Nieaktywne' }}</td>
                    <td>
                        <a href="{{ route('admin.contact-details.details', ['id' => $contactDetail->id]) }}"
                           class="btn btn-info">Szczegóły</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Brak aktywnych danych kontaktowych.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
