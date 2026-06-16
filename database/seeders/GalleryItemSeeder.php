<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GalleryItemSeeder extends Seeder
{
    public function run(): void
    {
        GalleryItem::create([
            'title' => 'Laminacja brwi',
            'description' => 'Efekt po zabiegu laminacji.',
            'image_path' => 'gallery/brwi1.jpg',
            'display_order' => 1,
        ]);

        GalleryItem::create([
            'title' => 'Stylizacja rzęs',
            'description' => 'Przedłużanie rzęs metodą 3D.',
            'image_path' => 'gallery/rzesy1.jpg',
            'display_order' => 2,
        ]);

        GalleryItem::create([
            'title' => 'Manicure',
            'description' => 'Stylizacja paznokci hybrydowych.',
            'image_path' => 'gallery/paznokcie1.jpg',
            'display_order' => 3,
        ]);
    }
}
