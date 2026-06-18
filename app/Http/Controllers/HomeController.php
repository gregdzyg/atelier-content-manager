<?php

namespace App\Http\Controllers;

use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $featuredServices = Service::where('is_active', true)
            ->orderBy('name')
            ->take(6)
            ->get();

        return view('public.home', [
            'featuredServices' => $featuredServices,
        ]);
    }
}
