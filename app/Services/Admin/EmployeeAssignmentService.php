<?php
namespace App\Services\Admin;
use App\Models\EmployeeService;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Employee;
use App\Models\Service;

class EmployeeAssignmentService
{
    public function getWithSearch(?string $search): Collection
    {
        $query = EmployeeService::with(['employee', 'service'])
        ->where('employee_services.is_active', true)
        ->whereHas('employee', function($query) {
           $query->where('is_active', true);
        })
        ->whereHas('service', function($query) {
            $query->where('is_active', true);
        });

        if($search) {
            $query->where(function($q) use($search) {
                $q->where('notes', 'like', "%{$search}%")
                    ->orWhereHas('employee', function ($employeeQuery) use($search) {
                        $employeeQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('service', function ($serviceQuery) use($search) {
                        $serviceQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $employeeServices = $query
            ->join('employees', 'employee_services.employee_id', '=', 'employees.id')
            ->select('employee_services.*')
            ->orderBy('employees.last_name')
            ->orderBy('employees.first_name')
            ->get();

        return $employeeServices;
    }

    public function getById(int $id): EmployeeService
    {
        return EmployeeService::findOrFail($id);
    }

    public function getDetailsById(int $id): EmployeeService
    {
        return EmployeeService::with(['employee', 'service'])->findOrFail($id);
    }

    public function create(array $validatedData): EmployeeService
    {
        return EmployeeService::create($validatedData);
    }

    public function update(int $id, array $validatedData)
    {
        $employeeService = $this->getById($id);
        $employeeService->update($validatedData);
        return $employeeService;
    }

    public function deactivate(int $id): void
    {
        $employeeService = $this->getById($id);
        $employeeService->update(['is_active' => false]);
    }

      public function activeEmployees(?int $selectedEmployeeId = null)
    {
        return Employee::where('is_active', true)
            ->when($selectedEmployeeId, function ($query) use ($selectedEmployeeId) {
                $query->orWhere('id', $selectedEmployeeId);
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    public function activeServices(?int $selectedServiceId = null)
    {
        return Service::where('is_active', true)
            ->when($selectedServiceId, function ($query) use ($selectedServiceId) {
                $query->orWhere('id', $selectedServiceId);
            })
            ->orderBy('name')
            ->get();
    }

}
