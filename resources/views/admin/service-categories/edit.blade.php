@extends('layouts.admin')

@section('title', 'Edycja kategorii usług')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.service-categories.update', ['id' => $serviceCategory->id]) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nazwa</label>
                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $serviceCategory->name) }}">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Opis</label>
                <textarea name="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="4">{{ old('description', $serviceCategory->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kolejność wyświetlania</label>
                <input type="number"
                       name="display_order"
                       class="form-control @error('display_order') is-invalid @enderror"
                       value="{{ old('display_order', $serviceCategory->display_order) }}"
                       min="0">

                @error('display_order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Zapisz zmiany
                </button>

                <a href="{{ route('admin.service-categories.details', ['id' => $serviceCategory->id]) }}"
                   class="btn btn-secondary">
                    Anuluj
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
