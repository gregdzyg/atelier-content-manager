@extends('layouts.admin')

@section('title', 'Edycja usługi')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.services.update', ['id' => $service->id]) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Kategoria</label>
                <select name="service_category_id"
                        class="form-select @error('service_category_id') is-invalid @enderror">
                    <option value="">Wybierz kategorię</option>
                    @foreach($serviceCategories as $serviceCategory)
                        <option value="{{ $serviceCategory->id }}"
                            @selected(old('service_category_id', $service->service_category_id) == $serviceCategory->id)>
                            {{ $serviceCategory->name }}
                        </option>
                    @endforeach
                </select>

                @error('service_category_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nazwa</label>
                <input type="text"
                       name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $service->name) }}">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Opis</label>
                <textarea name="description"
                          class="form-control @error('description') is-invalid @enderror"
                          rows="4">{{ old('description', $service->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Cena</label>
                    <input type="number"
                           name="price"
                           class="form-control @error('price') is-invalid @enderror"
                           value="{{ old('price', $service->price) }}"
                           min="0"
                           step="0.01">

                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Czas trwania w minutach</label>
                    <input type="number"
                           name="duration_minutes"
                           class="form-control @error('duration_minutes') is-invalid @enderror"
                           value="{{ old('duration_minutes', $service->duration_minutes) }}"
                           min="1">

                    @error('duration_minutes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox"
                       name="is_home_service"
                       value="1"
                       class="form-check-input"
                       id="is_home_service"
                       @checked(old('is_home_service', $service->is_home_service))>
                <label class="form-check-label" for="is_home_service">
                    Usługa domowa
                </label>
            </div>

            <div class="mb-3">
                <label class="form-label">Dopłata za usługę domową</label>
                <input type="number"
                       name="home_service_extra_price"
                       class="form-control @error('home_service_extra_price') is-invalid @enderror"
                       value="{{ old('home_service_extra_price', $service->home_service_extra_price) }}"
                       min="0"
                       step="0.01">

                @error('home_service_extra_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Zapisz zmiany
                </button>

                <a href="{{ route('admin.services.details', ['id' => $service->id]) }}"
                   class="btn btn-secondary">
                    Anuluj
                </a>
            </div>
        </form>

    </div>
</div>

@endsection
