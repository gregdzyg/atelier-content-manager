<?php

namespace App\Services\Admin;
use \Illuminate\Database\Eloquent\Collection;
use App\Models\ContactDetail;

class ContactDetailService
{


      public function getWithSearch(?string $search): Collection
    {
        return ContactDetail::where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('email')
            ->get();
    }

    public function getById(int $id): ContactDetail
    {
        return ContactDetail::findOrFail($id);
    }

    public function create(array $validatedData): ContactDetail
    {
        return ContactDetail::create($validatedData);
    }

    public function update(int $id, array $validatedData): ContactDetail
    {
        $contactDetail = $this->getById($id);
        $contactDetail->update($validatedData);
        return $contactDetail;
    }

    public function deactivate(int $id): void
    {
        $contactDetail = $this->getById($id);
        $contactDetail->update(['is_active' => false]);
    }
}
