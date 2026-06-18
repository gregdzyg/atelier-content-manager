@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-hero mb-5">
        <h2>Panel startowy</h2>
        <p>
            Szybki dostęp do najważniejszych obszarów zarządzania treścią salonu.
        </p>
    </div>

    <div class="row g-5 mb-5">
        <div class="col-lg-6">
            <div class="dashboard-card">
                <div>
                    <span class="dashboard-card-label">Pracownicy</span>
                    <div class="dashboard-card-number">{{ $activeEmployeesCount }}</div>
                    <p>Aktywni pracownicy widoczni w systemie.</p>
                </div>

                <div class="dashboard-card-actions">
                    <a href="{{ route('admin.employees.index') }}">Zarządzaj</a>
                    <a href="{{ route('admin.employees.create') }}">Dodaj</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-card">
                <div>
                    <span class="dashboard-card-label">Usługi</span>
                    <div class="dashboard-card-number">{{ $activeServicesCount }}</div>
                    <p>Aktywne usługi dostępne w ofercie salonu.</p>
                </div>

                <div class="dashboard-card-actions">
                    <a href="{{ route('admin.services.index') }}">Zarządzaj</a>
                    <a href="{{ route('admin.services.create') }}">Dodaj</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-card">
                <div>
                    <span class="dashboard-card-label">Galeria</span>
                    <div class="dashboard-card-number">{{ $activeGalleryItemsCount }}</div>
                    <p>Aktywne zdjęcia prezentujące realizacje salonu.</p>
                </div>

                <div class="dashboard-card-actions">
                    <a href="{{ route('admin.gallery-items.index') }}">Zarządzaj</a>
                    <a href="{{ route('admin.gallery-items.create') }}">Dodaj</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dashboard-card">
                <div>
                    <span class="dashboard-card-label">Aktualności</span>
                    <div class="dashboard-card-number">{{ $activeNewsCount }}</div>
                    <p>Aktywne wpisy informacyjne i promocyjne.</p>
                </div>

                <div class="dashboard-card-actions">
                    <a href="{{ route('admin.news.index') }}">Zarządzaj</a>
                    <a href="{{ route('admin.news.create') }}">Dodaj</a>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-config-card">
        <div>
            <h3>Konfiguracja systemu</h3>
            <p>
                Zarządzaj strukturą oferty, przypisaniami usług oraz danymi kontaktowymi salonu.
            </p>
        </div>

        <div class="dashboard-config-actions">
            <a href="{{ route('admin.service-categories.index') }}">Kategorie usług</a>
            <a href="{{ route('admin.employee-services.index') }}">Przypisania usług</a>
            <a href="{{ route('admin.contact-details.index') }}">Dane kontaktowe</a>
        </div>
    </div>
@endsection
