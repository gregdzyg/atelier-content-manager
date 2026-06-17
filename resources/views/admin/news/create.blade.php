@extends('layouts.admin')

@section('title', 'Nowa aktualność')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.news.store') }}">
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
                <label class="form-label">Treść</label>
                <textarea name="content"
                          class="form-control @error('content') is-invalid @enderror"
                          rows="6">{{ old('content') }}</textarea>

                @error('content')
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

            <div class="form-check mb-3">
                <input type="checkbox"
                       name="is_published"
                       value="1"
                       class="form-check-input"
                       id="is_published"
                       @checked(old('is_published'))>
                <label class="form-check-label" for="is_published">
                    Opublikowana
                </label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Dodaj aktualność
                </button>

                <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
                    Anuluj
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
