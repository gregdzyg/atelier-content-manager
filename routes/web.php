<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmployeeController as AdminEmployeeController;
use Illuminate\Support\Facades\Route;


Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/about', [AboutController::class, 'index']);

Route::get('/news', [NewsController::class, 'index']);

Route::get('/contact', [ContactController::class, 'index']);

Route::get('/offer', [OfferController::class, 'index']);

Route::get('/gallery', [GalleryController::class, 'index']);

Route::get('/employees', [EmployeeController::class, 'index']);

Route::get('/', [HomeController::class, 'index']);

Route::get('/admin/employees', [AdminEmployeeController::class, 'index'])
    ->name('admin.employees.index');

Route::get('/admin/employees/{id}/edit', [AdminEmployeeController::class, 'edit'])
    ->name('admin.employees.edit');

Route::put('/admin/employees/{id}', [AdminEmployeeController::class, 'update'])
    ->name('admin.employees.update');

Route::get('/admin/employees/create',
    [AdminEmployeeController::class, 'create'])
    ->name('admin.employees.create');

Route::post('/admin/employees',
    [AdminEmployeeController::class, 'store'])
    ->name('admin.employees.store');

Route::get('/admin/employees/{id}', [AdminEmployeeController::class, 'details'])
    ->name('admin.employees.details');

Route::get('/admin/employees/{id}/deactivate', [AdminEmployeeController::class, 'deactivate'])
    ->name('admin.employees.deactivate');
