<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ContactDetail;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
{
    View::composer('layouts.public', function ($view) {

        $contactDetail = ContactDetail::query()
            ->where('is_active', true)
            ->latest()
            ->first();

        $view->with('publicContactDetail', $contactDetail);
    });
}
}
