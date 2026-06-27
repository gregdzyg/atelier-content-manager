<?php

namespace App\Services\Admin;

use App\Models\GalleryItem;
use Illuminate\Database\Eloquent\Collection;

class GalleryItemService
{
    public function getWithSearch(?string $search): Collection
    {
        return GalleryItem::where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('image_path', 'like', "%{$search}%");
                });
            })
            ->orderBy('display_order')
            ->orderBy('title')
            ->get();
    }

    public function getById(int $id): GalleryItem
    {
        return GalleryItem::findOrFail($id);
    }

    public function create(array $validatedData): GalleryItem
    {
        return GalleryItem::create($validatedData);
    }

    public function update(int $id, array $validatedData): GalleryItem
    {
        $galleryItem = $this->getById($id);
        $galleryItem->update($validatedData);

        return $galleryItem;
    }

    public function deactivate(int $id): void
    {
        $galleryItem = $this->getById($id);
        $galleryItem->update(['is_active' => false]);
    }
}
