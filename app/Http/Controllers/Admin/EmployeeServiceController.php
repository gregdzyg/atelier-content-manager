<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\Admin\EmployeeAssignmentService;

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

    public function __construct(private EmployeeAssignmentService $employeeAssignmentService)
    {
    }


    public function index(Request $request)
    {
        $search = $request->query('search');
        $employeeServices = $this->employeeAssignmentService->getWithSearch($search);

        return view('admin.employee-services.index', [
            'employeeServices' => $employeeServices,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $employeeService = $this->employeeAssignmentService->getDetailsById($id);

        return view('admin.employee-services.details', [
            'employeeService' => $employeeService,
        ]);
    }

    public function create(Request $request)
    {
        $selectedEmployeeId = $request->query('employee_id');

        return view('admin.employee-services.create', [
            'employees' => $this->employeeAssignmentService->activeEmployees($selectedEmployeeId),
            'services' => $this->employeeAssignmentService->activeServices(),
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

        $employeeService = $this->employeeAssignmentService->create($validated);

        return redirect()
            ->route('admin.employee-services.details', ['id' => $employeeService->id])
            ->with('success', 'Przypisanie usługi zostało dodane.');
    }

    public function edit(int $id)
    {
        $employeeService = $this->employeeAssignmentService->getById($id);

        return view('admin.employee-services.edit', [
            'employeeService' => $employeeService,
            'employees' => $this->employeeAssignmentService->activeEmployees($employeeService->employee_id),
            'services' => $this->employeeAssignmentService->activeServices($employeeService->service_id),
        ]);
    }

    public function update(Request $request, int $id)
    {

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'service_id' => [
                'required',
                'exists:services,id',
                Rule::unique('employee_services')
                    ->where(function ($query) use ($request) {
                        return $query->where('employee_id', $request->input('employee_id'));
                    })
                    ->ignore($id),
            ],
            'notes' => 'nullable|string',
        ], $this->messages);

        $employeeService = $this->employeeAssignmentService->update($id, $validated);


        return redirect()
            ->route('admin.employee-services.details', ['id' => $employeeService->id])
            ->with('success', 'Przypisanie usługi zostało zaktualizowane.');
    }

    public function deactivate(int $id)
    {
        $employeeService = $this->employeeAssignmentService->getById($id);

        $employeeService->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.employee-services.index')
            ->with('success', 'Przypisanie usługi zostało dezaktywowane.');
    }


}
