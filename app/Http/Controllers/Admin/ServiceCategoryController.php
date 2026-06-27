<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\ServiceCategoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceCategoryController extends Controller
{
    private array $messages = [
        'name.required' => 'Nazwa kategorii jest wymagana.',
        'name.string' => 'Nazwa kategorii musi być tekstem.',
        'name.max' => 'Nazwa kategorii może mieć maksymalnie 255 znaków.',
        'name.unique' => 'Kategoria o takiej nazwie już istnieje.',
        'description.required' => 'Opis kategorii jest wymagany.',
        'description.string' => 'Opis kategorii musi być tekstem.',
        'display_order.integer' => 'Kolejność wyświetlania musi być liczbą całkowitą.',
        'display_order.min' => 'Kolejność wyświetlania nie może być ujemna.',
    ];

    public function __construct(private ServiceCategoryService $serviceCategoryService)
    {
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $serviceCategories = $this->serviceCategoryService->getWithSearch($search);

        return view('admin.service-categories.index', [
            'serviceCategories' => $serviceCategories,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $serviceCategory = $this->serviceCategoryService->getDetailsById($id);

        return view('admin.service-categories.details', [
            'serviceCategory' => $serviceCategory,
        ]);
    }

    public function create()
    {
        return view('admin.service-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('service_categories'),
            ],
            'description' => 'required|string',
            'display_order' => 'nullable|integer|min:0',
        ], $this->messages);

        $validated['display_order'] = $validated['display_order'] ?? 0;

        $serviceCategory = $this->serviceCategoryService->create($validated);

        return redirect()
            ->route('admin.service-categories.details', ['id' => $serviceCategory->id])
            ->with('success', 'Kategoria usług została dodana.');
    }

    public function edit(int $id)
    {
        $serviceCategory = $this->serviceCategoryService->getById($id);

        return view('admin.service-categories.edit', [
            'serviceCategory' => $serviceCategory,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $serviceCategory = $this->serviceCategoryService->getById($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('service_categories')->ignore($serviceCategory->id),
            ],
            'description' => 'required|string',
            'display_order' => 'nullable|integer|min:0',
        ], $this->messages);

        $validated['display_order'] = $validated['display_order'] ?? 0;

        $serviceCategory = $this->serviceCategoryService->update($id, $validated);

        return redirect()
            ->route('admin.service-categories.details', ['id' => $serviceCategory->id])
            ->with('success', 'Kategoria usług została zaktualizowana.');
    }

    public function deactivate(int $id)
    {
        $this->serviceCategoryService->deactivate($id);

        return redirect()
            ->route('admin.service-categories.index')
            ->with('success', 'Kategoria usług została dezaktywowana.');
    }
}
