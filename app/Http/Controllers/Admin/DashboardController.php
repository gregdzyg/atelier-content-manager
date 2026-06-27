<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;

class DashboardController extends Controller
{
    public function __construct(private DashboardService $dashboardService)
    {
    }

    public function index()
    {
        $counts = $this->dashboardService->getActiveCounts();

        return view('admin.dashboard', [
            'activeEmployeesCount' => $counts['activeEmployeesCount'],
            'activeServicesCount' => $counts['activeServicesCount'],
            'activeGalleryItemsCount' => $counts['activeGalleryItemsCount'],
            'activeNewsCount' => $counts['activeNewsCount'],
        ]);
    }
}
