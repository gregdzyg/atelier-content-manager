<?php

namespace App\Services\Admin;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Collection;

class EmployeeService
{
    public function getWithSearch(?string $search): Collection
    {
        return Employee::where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
           ->orderBy('last_name')
            ->get();

    }

    public function getById(int $id) : Employee
    {
        return Employee::findOrFail($id);
    }

     public function getDetailsById(int $id) : Employee
    {
        return Employee::with('employeeServices.service')->findOrFail($id);
    }

    public function create(array $validatedData): Employee
    {
        return Employee::create($validatedData);
    }

    public function update(int $id, array $validatedData): Employee
    {
        $employee = $this->getById($id);
        $employee->update($validatedData);
        return $employee;
    }

    public function deactivate(int $id): void
    {
        $employee = $this->getById($id);
        $employee->update(['is_active' => false]);
    }
}
