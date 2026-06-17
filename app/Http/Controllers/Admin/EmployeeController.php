<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    private array $messages = [
        'first_name.required' => 'Imię jest wymagane.',
        'first_name.string' => 'Imię musi być tekstem.',
        'first_name.max' => 'Imię może mieć maksymalnie 255 znaków.',

        'last_name.required' => 'Nazwisko jest wymagane.',
        'last_name.string' => 'Nazwisko musi być tekstem.',
        'last_name.max' => 'Nazwisko może mieć maksymalnie 255 znaków.',

        'email.required' => 'Adres email jest wymagany.',
        'email.email' => 'Podaj poprawny adres email.',
        'email.max' => 'Adres email może mieć maksymalnie 255 znaków.',
        'email.unique' => 'Pracownik o takim adresie email już istnieje.',

        'phone_number.required' => 'Numer telefonu jest wymagany.',
        'phone_number.string' => 'Numer telefonu musi być tekstem.',
        'phone_number.max' => 'Numer telefonu może mieć maksymalnie 20 znaków.',

        'position.required' => 'Stanowisko jest wymagane.',
        'position.string' => 'Stanowisko musi być tekstem.',
        'position.max' => 'Stanowisko może mieć maksymalnie 255 znaków.',

        'description.required' => 'Opis jest wymagany.',
        'description.string' => 'Opis musi być tekstem.',
        'description.min' => 'Opis musi mieć minimum 10 znaków.',

        'image_path.string' => 'Ścieżka do zdjęcia musi być tekstem.',
        'image_path.max' => 'Ścieżka do zdjęcia może mieć maksymalnie 255 znaków.',
    ];

    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Employee::where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                    ->orWhere('last_name', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%");
            });
        }

        $employees = $query->orderBy('last_name')->get();

        return view('admin.employees.index', [
            'employees' => $employees,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $employee = Employee::with('employeeServices.service')->findOrFail($id);

        return view('admin.employees.details', [
            'employee' => $employee,
        ]);
    }

    public function create()
    {
        return view('admin.employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('employees'),
            ],
            'phone_number' => 'required|string|max:20',
            'position' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'image_path' => 'nullable|string|max:255',
        ], $this->messages);

        $employee = Employee::create($validated);

        return redirect()
            ->route('admin.employees.details', ['id' => $employee->id])
            ->with('success', 'Nowy pracownik został dodany.');
    }

    public function edit(int $id)
    {
        $employee = Employee::findOrFail($id);

        return view('admin.employees.edit', [
            'employee' => $employee,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('employees')->ignore($employee->id),
            ],
            'phone_number' => 'required|string|max:20',
            'position' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'image_path' => 'nullable|string|max:255',
        ], $this->messages);

        $employee->update($validated);

        return redirect()
            ->route('admin.employees.details', ['id' => $employee->id])
            ->with('success', 'Dane pracownika zostały zaktualizowane.');
    }

    public function deactivate(int $id)
    {
        $employee = Employee::findOrFail($id);

        $employee->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Pracownik został dezaktywowany.');
    }
}
