<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;


Route::get('/admin/dashboard', [DashboardController::class, 'index']);

Route::get('/about', [AboutController::class, 'index']);

Route::get('/news', [NewsController::class, 'index']);

Route::get('/contact', [ContactController::class, 'index']);

Route::get('/offer', [OfferController::class, 'index']);

Route::get('/gallery', [GalleryController::class, 'index']);

Route::get('/employees', [EmployeeController::class, 'index']);

Route::get('/', [HomeController::class, 'index']);
