<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Service;

class DashboardController extends Controller
{
    public function index()
    {
        $activeEmployeesCount = Employee::where('is_active', true)->count();
        $activeServicesCount = Service::where('is_active', true)->count();
        $activeGalleryItemsCount = GalleryItem::where('is_active', true)->count();
        $activeNewsCount = News::where('is_active', true)->count();

        return view('admin.dashboard', [
            'activeEmployeesCount' => $activeEmployeesCount,
            'activeServicesCount' => $activeServicesCount,
            'activeGalleryItemsCount' => $activeGalleryItemsCount,
            'activeNewsCount' => $activeNewsCount,
        ]);
    }
}
