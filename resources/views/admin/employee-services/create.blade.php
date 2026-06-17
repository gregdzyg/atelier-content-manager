@extends('layouts.admin')

@section('title', 'Nowe przypisanie usługi')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.employee-services.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pracownik</label>
                <select name="employee_id"
                        class="form-select @error('employee_id') is-invalid @enderror">
                    <option value="">Wybierz pracownika</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(old('employee_id', $selectedEmployeeId) == $employee->id)>
                            {{ $employee->first_name }} {{ $employee->last_name }}
                        </option>
                    @endforeach
                </select>

                @error('employee_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Usługa</label>
                <select name="service_id"
                        class="form-select @error('service_id') is-invalid @enderror">
                    <option value="">Wybierz usługę</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                            {{ $service->name }}
                        </option>
                    @endforeach
                </select>

                @error('service_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Notatki</label>
                <textarea name="notes"
                          class="form-control @error('notes') is-invalid @enderror"
                          rows="4">{{ old('notes') }}</textarea>

                @error('notes')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Dodaj przypisanie
                </button>

                <a href="{{ route('admin.employee-services.index') }}" class="btn btn-secondary">
                    Anuluj
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
