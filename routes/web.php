<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContactDetailController as AdminContactDetailController;
use App\Http\Controllers\Admin\EmployeeController as AdminEmployeeController;
use App\Http\Controllers\Admin\EmployeeServiceController as AdminEmployeeServiceController;
use App\Http\Controllers\Admin\GalleryItemController as AdminGalleryItemController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ServiceCategoryController as AdminServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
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

Route::get('/admin/service-categories', [AdminServiceCategoryController::class, 'index'])
    ->name('admin.service-categories.index');

Route::get('/admin/service-categories/create', [AdminServiceCategoryController::class, 'create'])
    ->name('admin.service-categories.create');

Route::post('/admin/service-categories', [AdminServiceCategoryController::class, 'store'])
    ->name('admin.service-categories.store');

Route::get('/admin/service-categories/{id}/edit', [AdminServiceCategoryController::class, 'edit'])
    ->name('admin.service-categories.edit');

Route::put('/admin/service-categories/{id}', [AdminServiceCategoryController::class, 'update'])
    ->name('admin.service-categories.update');

Route::get('/admin/service-categories/{id}/deactivate', [AdminServiceCategoryController::class, 'deactivate'])
    ->name('admin.service-categories.deactivate');

Route::get('/admin/service-categories/{id}', [AdminServiceCategoryController::class, 'details'])
    ->name('admin.service-categories.details');

Route::get('/admin/services', [AdminServiceController::class, 'index'])
    ->name('admin.services.index');

Route::get('/admin/services/create', [AdminServiceController::class, 'create'])
    ->name('admin.services.create');

Route::post('/admin/services', [AdminServiceController::class, 'store'])
    ->name('admin.services.store');

Route::get('/admin/services/{id}/edit', [AdminServiceController::class, 'edit'])
    ->name('admin.services.edit');

Route::put('/admin/services/{id}', [AdminServiceController::class, 'update'])
    ->name('admin.services.update');

Route::get('/admin/services/{id}/deactivate', [AdminServiceController::class, 'deactivate'])
    ->name('admin.services.deactivate');

Route::get('/admin/services/{id}', [AdminServiceController::class, 'details'])
    ->name('admin.services.details');

Route::get('/admin/gallery-items', [AdminGalleryItemController::class, 'index'])
    ->name('admin.gallery-items.index');

Route::get('/admin/gallery-items/create', [AdminGalleryItemController::class, 'create'])
    ->name('admin.gallery-items.create');

Route::post('/admin/gallery-items', [AdminGalleryItemController::class, 'store'])
    ->name('admin.gallery-items.store');

Route::get('/admin/gallery-items/{id}/edit', [AdminGalleryItemController::class, 'edit'])
    ->name('admin.gallery-items.edit');

Route::put('/admin/gallery-items/{id}', [AdminGalleryItemController::class, 'update'])
    ->name('admin.gallery-items.update');

Route::get('/admin/gallery-items/{id}/deactivate', [AdminGalleryItemController::class, 'deactivate'])
    ->name('admin.gallery-items.deactivate');

Route::get('/admin/gallery-items/{id}', [AdminGalleryItemController::class, 'details'])
    ->name('admin.gallery-items.details');

Route::get('/admin/contact-details', [AdminContactDetailController::class, 'index'])
    ->name('admin.contact-details.index');

Route::get('/admin/contact-details/create', [AdminContactDetailController::class, 'create'])
    ->name('admin.contact-details.create');

Route::post('/admin/contact-details', [AdminContactDetailController::class, 'store'])
    ->name('admin.contact-details.store');

Route::get('/admin/contact-details/{id}/edit', [AdminContactDetailController::class, 'edit'])
    ->name('admin.contact-details.edit');

Route::put('/admin/contact-details/{id}', [AdminContactDetailController::class, 'update'])
    ->name('admin.contact-details.update');

Route::get('/admin/contact-details/{id}/deactivate', [AdminContactDetailController::class, 'deactivate'])
    ->name('admin.contact-details.deactivate');

Route::get('/admin/contact-details/{id}', [AdminContactDetailController::class, 'details'])
    ->name('admin.contact-details.details');

Route::get('/admin/news', [AdminNewsController::class, 'index'])
    ->name('admin.news.index');

Route::get('/admin/news/create', [AdminNewsController::class, 'create'])
    ->name('admin.news.create');

Route::post('/admin/news', [AdminNewsController::class, 'store'])
    ->name('admin.news.store');

Route::get('/admin/news/{id}/edit', [AdminNewsController::class, 'edit'])
    ->name('admin.news.edit');

Route::put('/admin/news/{id}', [AdminNewsController::class, 'update'])
    ->name('admin.news.update');

Route::get('/admin/news/{id}/deactivate', [AdminNewsController::class, 'deactivate'])
    ->name('admin.news.deactivate');

Route::get('/admin/news/{id}', [AdminNewsController::class, 'details'])
    ->name('admin.news.details');

Route::get('/admin/employee-services', [AdminEmployeeServiceController::class, 'index'])
    ->name('admin.employee-services.index');

Route::get('/admin/employee-services/create', [AdminEmployeeServiceController::class, 'create'])
    ->name('admin.employee-services.create');

Route::post('/admin/employee-services', [AdminEmployeeServiceController::class, 'store'])
    ->name('admin.employee-services.store');

Route::get('/admin/employee-services/{id}/edit', [AdminEmployeeServiceController::class, 'edit'])
    ->name('admin.employee-services.edit');

Route::put('/admin/employee-services/{id}', [AdminEmployeeServiceController::class, 'update'])
    ->name('admin.employee-services.update');

Route::get('/admin/employee-services/{id}/deactivate', [AdminEmployeeServiceController::class, 'deactivate'])
    ->name('admin.employee-services.deactivate');

Route::get('/admin/employee-services/{id}', [AdminEmployeeServiceController::class, 'details'])
    ->name('admin.employee-services.details');
