<?php

namespace Database\Seeders;

use App\Models\ContactDetail;
use Illuminate\Database\Seeder;

class ContactDetailSeeder extends Seeder
{
    public function run(): void
    {
        ContactDetail::create([
            'phone' => '500123456',
            'email' => 'kontakt@atelier.local',
            'address' => 'ul. Piękna 15, Lublin',
            'instagram_url' => 'https://instagram.com/atelier',
            'facebook_url' => 'https://facebook.com/atelier',
            'tiktok_url' => 'https://tiktok.com/atelier',
            'google_maps_url' => 'https://maps.google.com/?q=atelier',
            'opening_hours' => 'Pon-Pt 09:00-18:00',
        ]);
    }
}
