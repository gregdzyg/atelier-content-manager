<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactDetail;

class ContactController extends Controller
{
    public function index()
    {
        $contactDetail = ContactDetail::where('is_active', true)
            ->latest()
            ->first();

        return view('public.contact', [
            'contactDetail' => $contactDetail,
        ]);
    }
}
