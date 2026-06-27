<?php

namespace App\Services\Admin;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Collection;

class ServiceCategoryService
{
    public function getWithSearch(?string $search): Collection
    {
        return ServiceCategory::where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();
    }

    public function getById(int $id): ServiceCategory
    {
        return ServiceCategory::findOrFail($id);
    }

    public function getDetailsById(int $id): ServiceCategory
    {
        return ServiceCategory::with('services')->findOrFail($id);
    }

    public function create(array $validatedData): ServiceCategory
    {
        return ServiceCategory::create($validatedData);
    }

    public function update(int $id, array $validatedData): ServiceCategory
    {
        $serviceCategory = $this->getById($id);
        $serviceCategory->update($validatedData);

        return $serviceCategory;
    }

    public function deactivate(int $id): void
    {
        $serviceCategory = $this->getById($id);
        $serviceCategory->update(['is_active' => false]);
    }
}
