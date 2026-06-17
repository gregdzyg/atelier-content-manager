<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeService;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeServiceController extends Controller
{
    private array $messages = [
        'employee_id.required' => 'Pracownik jest wymagany.',
        'employee_id.exists' => 'Wybrany pracownik nie istnieje.',
        'service_id.required' => 'Usługa jest wymagana.',
        'service_id.exists' => 'Wybrana usługa nie istnieje.',
        'service_id.unique' => 'Ten pracownik ma już przypisaną tę usługę.',
        'notes.string' => 'Notatki muszą być tekstem.',
    ];

    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = EmployeeService::with(['employee', 'service'])
            ->where('employee_services.is_active', true)
            ->whereHas('employee', function ($q) {
                 $q->where('is_active', true);
            })
            ->whereHas('service', function ($q) {
                $q->where('is_active', true);
         });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('notes', 'like', "%$search%")
                    ->orWhereHas('employee', function ($employeeQuery) use ($search) {
                        $employeeQuery->where('first_name', 'like', "%$search%")
                            ->orWhere('last_name', 'like', "%$search%")
                            ->orWhere('email', 'like', "%$search%");
                    })
                    ->orWhereHas('service', function ($serviceQuery) use ($search) {
                        $serviceQuery->where('name', 'like', "%$search%");
                    });
            });
        }

        $employeeServices = $query
            ->join('employees', 'employee_services.employee_id', '=', 'employees.id')
            ->select('employee_services.*')
            ->orderBy('employees.last_name')
            ->orderBy('employees.first_name')
            ->get();

        return view('admin.employee-services.index', [
            'employeeServices' => $employeeServices,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $employeeService = EmployeeService::with(['employee', 'service'])->findOrFail($id);

        return view('admin.employee-services.details', [
            'employeeService' => $employeeService,
        ]);
    }

    public function create(Request $request)
    {
        $selectedEmployeeId = $request->query('employee_id');

        return view('admin.employee-services.create', [
            'employees' => $this->activeEmployees($selectedEmployeeId),
            'services' => $this->activeServices(),
            'selectedEmployeeId' => $selectedEmployeeId,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'service_id' => [
                'required',
                'exists:services,id',
                Rule::unique('employee_services')->where(function ($query) use ($request) {
                    return $query->where('employee_id', $request->input('employee_id'));
                }),
            ],
            'notes' => 'nullable|string',
        ], $this->messages);

        $employeeService = EmployeeService::create($validated);

        return redirect()
            ->route('admin.employee-services.details', ['id' => $employeeService->id])
            ->with('success', 'Przypisanie usługi zostało dodane.');
    }

    public function edit(int $id)
    {
        $employeeService = EmployeeService::findOrFail($id);

        return view('admin.employee-services.edit', [
            'employeeService' => $employeeService,
            'employees' => $this->activeEmployees($employeeService->employee_id),
            'services' => $this->activeServices($employeeService->service_id),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $employeeService = EmployeeService::findOrFail($id);

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'service_id' => [
                'required',
                'exists:services,id',
                Rule::unique('employee_services')
                    ->where(function ($query) use ($request) {
                        return $query->where('employee_id', $request->input('employee_id'));
                    })
                    ->ignore($employeeService->id),
            ],
            'notes' => 'nullable|string',
        ], $this->messages);

        $employeeService->update($validated);

        return redirect()
            ->route('admin.employee-services.details', ['id' => $employeeService->id])
            ->with('success', 'Przypisanie usługi zostało zaktualizowane.');
    }

    public function deactivate(int $id)
    {
        $employeeService = EmployeeService::findOrFail($id);

        $employeeService->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.employee-services.index')
            ->with('success', 'Przypisanie usługi zostało dezaktywowane.');
    }

    private function activeEmployees(?int $selectedEmployeeId = null)
    {
        return Employee::where('is_active', true)
            ->when($selectedEmployeeId, function ($query) use ($selectedEmployeeId) {
                $query->orWhere('id', $selectedEmployeeId);
            })
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    private function activeServices(?int $selectedServiceId = null)
    {
        return Service::where('is_active', true)
            ->when($selectedServiceId, function ($query) use ($selectedServiceId) {
                $query->orWhere('id', $selectedServiceId);
            })
            ->orderBy('name')
            ->get();
    }
}
