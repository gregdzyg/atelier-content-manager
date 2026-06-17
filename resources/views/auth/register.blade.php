@extends('layouts.admin')

@section('content')
    <div class="container mt-4">
        <h1>Rejestracja administratora</h1>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Imię i nazwisko</label>
                <input
                    type="text"
                    class="form-control"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                >

                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adres e-mail</label>
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                >

                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Hasło</label>
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    name="password"
                >

                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">
                    Powtórz hasło
                </label>

                <input
                    type="password"
                    class="form-control"
                    id="password_confirmation"
                    name="password_confirmation"
                >
            </div>

            <div class="mb-3">
                <label for="admin_code" class="form-label">
                    Kod administratora
                </label>

                <input
                    type="password"
                    class="form-control"
                    id="admin_code"
                    name="admin_code"
                >

                @error('admin_code')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Zarejestruj
            </button>
        </form>
    </div>
@endsection
