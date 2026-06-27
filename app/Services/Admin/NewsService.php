<?php

namespace App\Services\Admin;

use App\Models\News;
use Illuminate\Database\Eloquent\Collection;

class NewsService
{
    public function getWithSearch(?string $search): Collection
    {
        return News::where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->get();
    }

    public function getById(int $id): News
    {
        return News::findOrFail($id);
    }

    public function create(array $validatedData): News
    {
        return News::create($validatedData);
    }

    public function update(int $id, array $validatedData): News
    {
        $newsItem = $this->getById($id);
        $newsItem->update($validatedData);

        return $newsItem;
    }

    public function deactivate(int $id): void
    {
        $newsItem = $this->getById($id);
        $newsItem->update(['is_active' => false]);
    }
}
