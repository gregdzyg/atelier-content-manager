<?php

namespace App\Services\Admin;

use App\Models\Employee;
use App\Models\GalleryItem;
use App\Models\News;
use App\Models\Service;

class DashboardService
{
    public function getActiveCounts(): array
    {
        return [
            'activeEmployeesCount' => Employee::where('is_active', true)->count(),
            'activeServicesCount' => Service::where('is_active', true)->count(),
            'activeGalleryItemsCount' => GalleryItem::where('is_active', true)->count(),
            'activeNewsCount' => News::where('is_active', true)->count(),
        ];
    }
}
