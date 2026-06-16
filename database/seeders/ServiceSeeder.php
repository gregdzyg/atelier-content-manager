<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [

            [
                'service_category_id' => 1,
                'name' => 'Laminacja brwi',
                'description' => 'Modelowanie i utrwalenie kształtu brwi.',
                'price' => 120,
                'duration_minutes' => 60,
            ],

            [
                'service_category_id' => 1,
                'name' => 'Henna pudrowa',
                'description' => 'Koloryzacja oraz regulacja brwi.',
                'price' => 90,
                'duration_minutes' => 45,
            ],

            [
                'service_category_id' => 2,
                'name' => 'Przedłużanie rzęs 2D',
                'description' => 'Naturalne zagęszczenie rzęs.',
                'price' => 180,
                'duration_minutes' => 120,
            ],

            [
                'service_category_id' => 2,
                'name' => 'Przedłużanie rzęs 3D',
                'description' => 'Mocniejszy efekt objętości.',
                'price' => 220,
                'duration_minutes' => 150,
            ],

            [
                'service_category_id' => 3,
                'name' => 'Manicure hybrydowy',
                'description' => 'Stylizacja paznokci lakierem hybrydowym.',
                'price' => 110,
                'duration_minutes' => 90,
            ],

            [
                'service_category_id' => 4,
                'name' => 'Makijaż okolicznościowy',
                'description' => 'Makijaż na specjalne okazje.',
                'price' => 200,
                'duration_minutes' => 90,
            ],

            [
                'service_category_id' => 5,
                'name' => 'Masaż relaksacyjny',
                'description' => 'Masaż całego ciała.',
                'price' => 180,
                'duration_minutes' => 60,
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
