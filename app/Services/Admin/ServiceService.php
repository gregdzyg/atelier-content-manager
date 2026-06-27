<?php

namespace App\Services\Admin;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Collection;

class ServiceService
{
    public function getWithSearch(?string $search): Collection
    {
        return Service::with('category')
            ->where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('name')
            ->get();
    }

    public function getById(int $id): Service
    {
        return Service::findOrFail($id);
    }

    public function getDetailsById(int $id): Service
    {
        return Service::with(['category', 'employees'])->findOrFail($id);
    }

    public function create(array $validatedData): Service
    {
        return Service::create($validatedData);
    }

    public function update(int $id, array $validatedData): Service
    {
        $service = $this->getById($id);
        $service->update($validatedData);

        return $service;
    }

    public function deactivate(int $id): void
    {
        $service = $this->getById($id);
        $service->update(['is_active' => false]);
    }

    public function activeServiceCategories(?int $selectedServiceCategoryId = null): Collection
    {
        return ServiceCategory::where('is_active', true)
            ->when($selectedServiceCategoryId !== null, function ($query) use ($selectedServiceCategoryId) {
                $query->orWhere('id', $selectedServiceCategoryId);
            })
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();
    }
}
