@extends('layouts.admin')

@section('title', 'Edycja danych kontaktowych')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body">

        <form method="POST" action="{{ route('admin.contact-details.update', ['id' => $contactDetail->id]) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $contactDetail->phone) }}">
                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $contactDetail->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Adres</label>
                <input type="text" name="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $contactDetail->address) }}">
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Instagram URL</label>
                <input type="url" name="instagram_url" class="form-control @error('instagram_url') is-invalid @enderror" value="{{ old('instagram_url', $contactDetail->instagram_url) }}">
                @error('instagram_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Facebook URL</label>
                <input type="url" name="facebook_url" class="form-control @error('facebook_url') is-invalid @enderror" value="{{ old('facebook_url', $contactDetail->facebook_url) }}">
                @error('facebook_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">TikTok URL</label>
                <input type="url" name="tiktok_url" class="form-control @error('tiktok_url') is-invalid @enderror" value="{{ old('tiktok_url', $contactDetail->tiktok_url) }}">
                @error('tiktok_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Google Maps URL</label>
                <input type="url" name="google_maps_url" class="form-control @error('google_maps_url') is-invalid @enderror" value="{{ old('google_maps_url', $contactDetail->google_maps_url) }}">
                @error('google_maps_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Godziny otwarcia</label>
                <textarea name="opening_hours" class="form-control @error('opening_hours') is-invalid @enderror" rows="4">{{ old('opening_hours', $contactDetail->opening_hours) }}</textarea>
                @error('opening_hours')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
                <a href="{{ route('admin.contact-details.details', ['id' => $contactDetail->id]) }}" class="btn btn-secondary">Anuluj</a>
            </div>
        </form>

    </div>
</div>

@endsection
