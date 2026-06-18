<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;

class OfferController extends Controller
{
    public function index()
    {
        $serviceCategories = ServiceCategory::where('is_active', true)
            ->with([
                'services' => function ($query) {
                    $query->where('is_active', true)
                        ->orderBy('name');
                }
            ])
            ->orderBy('name')
            ->get();

        $servicesWithoutCategory = Service::where('is_active', true)
            ->whereNull('service_category_id')
            ->orderBy('name')
            ->get();

        return view('public.offer', [
            'serviceCategories' => $serviceCategories,
            'servicesWithoutCategory' => $servicesWithoutCategory,
        ]);
    }
}
