@extends('layouts.admin')

@section('title', 'Pracownicy')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Pracownicy</h2>

        <a href="{{ route('admin.employees.create') }}"
           class="btn btn-success">
            Dodaj pracownika
        </a>
    </div>

    <table class="table admin-table">
        <thead>
            <tr>
                <th>Imię i nazwisko</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Stanowisko</th>
                <th>Status</th>
                <th>Akcje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->first_name }} {{ $employee->last_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->phone_number }}</td>
                    <td>{{ $employee->position }}</td>
                    <td>{{ $employee->is_active ? 'Aktywny' : 'Nieaktywny' }}</td>
                    <td>
                        <a href="{{ route('admin.employees.details', ['id' => $employee->id]) }}"
                            class="btn btn-info">Szczegóły</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
