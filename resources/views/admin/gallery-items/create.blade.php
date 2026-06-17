@extends('layouts.admin')

@section('title', 'Nowy element galerii')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.gallery-items.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tytuł</label>
                <input type="text"
                       name="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}">

                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Opis</label>
                <textarea name="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="4">{{ old('description') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ścieżka do zdjęcia</label>
                <input type="text"
                       name="image_path"
                       class="form-control @error('image_path') is-invalid @enderror"
                       value="{{ old('image_path') }}">

                @error('image_path')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kolejność wyświetlania</label>
                <input type="number"
                       name="display_order"
                       class="form-control @error('display_order') is-invalid @enderror"
                       value="{{ old('display_order', 0) }}"
                       min="0">

                @error('display_order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Dodaj element
                </button>

                <a href="{{ route('admin.gallery-items.index') }}" class="btn btn-secondary">
                    Anuluj
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
