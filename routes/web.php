<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\Admin\ContactDetailController as AdminContactDetailController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController as AdminEmployeeController;
use App\Http\Controllers\Admin\EmployeeServiceController as AdminEmployeeServiceController;
use App\Http\Controllers\Admin\GalleryItemController as AdminGalleryItemController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ServiceCategoryController as AdminServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth
|--------------------------------------------------------------------------
*/

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Public pages
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index']);

Route::get('/about', [AboutController::class, 'index']);

Route::get('/news', [NewsController::class, 'index']);

Route::get('/contact', [ContactController::class, 'index']);

Route::get('/offer', [OfferController::class, 'index']);

Route::get('/gallery', [GalleryController::class, 'index']);

Route::get('/employees', [EmployeeController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Admin CMS
|--------------------------------------------------------------------------
*/

Route::middleware('auth')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/employees', [AdminEmployeeController::class, 'index'])
            ->name('employees.index');

        Route::get('/employees/create', [AdminEmployeeController::class, 'create'])
            ->name('employees.create');

        Route::post('/employees', [AdminEmployeeController::class, 'store'])
            ->name('employees.store');

        Route::get('/employees/{id}/edit', [AdminEmployeeController::class, 'edit'])
            ->name('employees.edit');

        Route::put('/employees/{id}', [AdminEmployeeController::class, 'update'])
            ->name('employees.update');

        Route::get('/employees/{id}/deactivate', [AdminEmployeeController::class, 'deactivate'])
            ->name('employees.deactivate');

        Route::get('/employees/{id}', [AdminEmployeeController::class, 'details'])
            ->name('employees.details');

        Route::get('/service-categories', [AdminServiceCategoryController::class, 'index'])
            ->name('service-categories.index');

        Route::get('/service-categories/create', [AdminServiceCategoryController::class, 'create'])
            ->name('service-categories.create');

        Route::post('/service-categories', [AdminServiceCategoryController::class, 'store'])
            ->name('service-categories.store');

        Route::get('/service-categories/{id}/edit', [AdminServiceCategoryController::class, 'edit'])
            ->name('service-categories.edit');

        Route::put('/service-categories/{id}', [AdminServiceCategoryController::class, 'update'])
            ->name('service-categories.update');

        Route::get('/service-categories/{id}/deactivate', [AdminServiceCategoryController::class, 'deactivate'])
            ->name('service-categories.deactivate');

        Route::get('/service-categories/{id}', [AdminServiceCategoryController::class, 'details'])
            ->name('service-categories.details');

        Route::get('/services', [AdminServiceController::class, 'index'])
            ->name('services.index');

        Route::get('/services/create', [AdminServiceController::class, 'create'])
            ->name('services.create');

        Route::post('/services', [AdminServiceController::class, 'store'])
            ->name('services.store');

        Route::get('/services/{id}/edit', [AdminServiceController::class, 'edit'])
            ->name('services.edit');

        Route::put('/services/{id}', [AdminServiceController::class, 'update'])
            ->name('services.update');

        Route::get('/services/{id}/deactivate', [AdminServiceController::class, 'deactivate'])
            ->name('services.deactivate');

        Route::get('/services/{id}', [AdminServiceController::class, 'details'])
            ->name('services.details');

        Route::get('/gallery-items', [AdminGalleryItemController::class, 'index'])
            ->name('gallery-items.index');

        Route::get('/gallery-items/create', [AdminGalleryItemController::class, 'create'])
            ->name('gallery-items.create');

        Route::post('/gallery-items', [AdminGalleryItemController::class, 'store'])
            ->name('gallery-items.store');

        Route::get('/gallery-items/{id}/edit', [AdminGalleryItemController::class, 'edit'])
            ->name('gallery-items.edit');

        Route::put('/gallery-items/{id}', [AdminGalleryItemController::class, 'update'])
            ->name('gallery-items.update');

        Route::get('/gallery-items/{id}/deactivate', [AdminGalleryItemController::class, 'deactivate'])
            ->name('gallery-items.deactivate');

        Route::get('/gallery-items/{id}', [AdminGalleryItemController::class, 'details'])
            ->name('gallery-items.details');

        Route::get('/contact-details', [AdminContactDetailController::class, 'index'])
            ->name('contact-details.index');

        Route::get('/contact-details/create', [AdminContactDetailController::class, 'create'])
            ->name('contact-details.create');

        Route::post('/contact-details', [AdminContactDetailController::class, 'store'])
            ->name('contact-details.store');

        Route::get('/contact-details/{id}/edit', [AdminContactDetailController::class, 'edit'])
            ->name('contact-details.edit');

        Route::put('/contact-details/{id}', [AdminContactDetailController::class, 'update'])
            ->name('contact-details.update');

        Route::get('/contact-details/{id}/deactivate', [AdminContactDetailController::class, 'deactivate'])
            ->name('contact-details.deactivate');

        Route::get('/contact-details/{id}', [AdminContactDetailController::class, 'details'])
            ->name('contact-details.details');

        Route::get('/news', [AdminNewsController::class, 'index'])
            ->name('news.index');

        Route::get('/news/create', [AdminNewsController::class, 'create'])
            ->name('news.create');

        Route::post('/news', [AdminNewsController::class, 'store'])
            ->name('news.store');

        Route::get('/news/{id}/edit', [AdminNewsController::class, 'edit'])
            ->name('news.edit');

        Route::put('/news/{id}', [AdminNewsController::class, 'update'])
            ->name('news.update');

        Route::get('/news/{id}/deactivate', [AdminNewsController::class, 'deactivate'])
            ->name('news.deactivate');

        Route::get('/news/{id}', [AdminNewsController::class, 'details'])
            ->name('news.details');

        Route::get('/employee-services', [AdminEmployeeServiceController::class, 'index'])
            ->name('employee-services.index');

        Route::get('/employee-services/create', [AdminEmployeeServiceController::class, 'create'])
            ->name('employee-services.create');

        Route::post('/employee-services', [AdminEmployeeServiceController::class, 'store'])
            ->name('employee-services.store');

        Route::get('/employee-services/{id}/edit', [AdminEmployeeServiceController::class, 'edit'])
            ->name('employee-services.edit');

        Route::put('/employee-services/{id}', [AdminEmployeeServiceController::class, 'update'])
            ->name('employee-services.update');

        Route::get('/employee-services/{id}/deactivate', [AdminEmployeeServiceController::class, 'deactivate'])
            ->name('employee-services.deactivate');

        Route::get('/employee-services/{id}', [AdminEmployeeServiceController::class, 'details'])
            ->name('employee-services.details');
    });
