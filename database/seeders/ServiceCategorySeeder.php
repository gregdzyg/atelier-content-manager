<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        ServiceCategory::create([
            'name' => 'Brwi',
            'description' => 'Usługi związane ze stylizacją i pielęgnacją brwi'
        ]);

        ServiceCategory::create([
            'name' => 'Rzęsy',
            'description' => 'Usługi związane ze stylizacją i pielęgnacją rzęs'
        ]);

        ServiceCategory::create([
            'name' => 'Paznokcie',
            'description' => 'Usługi związane z pielęgnacją paznokci'
        ]);

        ServiceCategory::create([
            'name' => 'Makijaż',
            'description' => 'Wszystko związane z makijażem'
        ]);

        ServiceCategory::create([
            'name' => 'Masaż',
            'description' => 'Masaże relaksacyjne, sportowe i lecznicze'
        ]);
    }
}
