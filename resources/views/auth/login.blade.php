@extends('layouts.admin')

@section('content')
    <div class="container mt-4">
        <h1>Logowanie do panelu administratora</h1>

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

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

            <button type="submit" class="btn btn-primary">
                Zaloguj się
            </button>

            <a href="{{ route('register') }}" class="btn btn-link">
                Utwórz konto administratora
            </a>
        </form>
        @if(session('success'))
            <div class="alert alert-success mb-3 mt-3">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    </div>
@endsection
