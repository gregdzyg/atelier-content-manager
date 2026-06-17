<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    private array $messages = [
        'service_category_id.required' => 'Kategoria usługi jest wymagana.',
        'service_category_id.exists' => 'Wybrana kategoria usługi nie istnieje.',
        'name.required' => 'Nazwa usługi jest wymagana.',
        'name.string' => 'Nazwa usługi musi być tekstem.',
        'name.max' => 'Nazwa usługi może mieć maksymalnie 255 znaków.',
        'name.unique' => 'Usługa o takiej nazwie już istnieje.',
        'description.required' => 'Opis usługi jest wymagany.',
        'description.string' => 'Opis usługi musi być tekstem.',
        'price.required' => 'Cena usługi jest wymagana.',
        'price.numeric' => 'Cena usługi musi być liczbą.',
        'price.min' => 'Cena usługi nie może być ujemna.',
        'duration_minutes.required' => 'Czas trwania usługi jest wymagany.',
        'duration_minutes.integer' => 'Czas trwania usługi musi być liczbą całkowitą.',
        'duration_minutes.min' => 'Czas trwania usługi musi wynosić co najmniej 1 minutę.',
        'home_service_extra_price.numeric' => 'Dopłata za usługę domową musi być liczbą.',
        'home_service_extra_price.min' => 'Dopłata za usługę domową nie może być ujemna.',
    ];

    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Service::with('category')->where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhereHas('category', function ($categoryQuery) use ($search) {
                        $categoryQuery->where('name', 'like', "%$search%");
                    });
            });
        }

        $services = $query->orderBy('name')->get();

        return view('admin.services.index', [
            'services' => $services,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $service = Service::with(['category', 'employees'])->findOrFail($id);

        return view('admin.services.details', [
            'service' => $service,
        ]);
    }

    public function create()
    {
        $serviceCategories = ServiceCategory::where('is_active', true)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return view('admin.services.create', [
            'serviceCategories' => $serviceCategories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services'),
            ],
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'home_service_extra_price' => 'nullable|numeric|min:0',
        ], $this->messages);

        $validated['is_home_service'] = $request->boolean('is_home_service');

        if (! $validated['is_home_service']) {
            $validated['home_service_extra_price'] = null;
        }

        $service = Service::create($validated);

        return redirect()
            ->route('admin.services.details', ['id' => $service->id])
            ->with('success', 'Usługa została dodana.');
    }

    public function edit(int $id)
    {
        $service = Service::findOrFail($id);
        $serviceCategories = ServiceCategory::where('is_active', true)
            ->orWhere('id', $service->service_category_id)
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        return view('admin.services.edit', [
            'service' => $service,
            'serviceCategories' => $serviceCategories,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'service_category_id' => 'required|exists:service_categories,id',
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('services')->ignore($service->id),
            ],
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'home_service_extra_price' => 'nullable|numeric|min:0',
        ], $this->messages);

        $validated['is_home_service'] = $request->boolean('is_home_service');

        if (! $validated['is_home_service']) {
            $validated['home_service_extra_price'] = null;
        }

        $service->update($validated);

        return redirect()
            ->route('admin.services.details', ['id' => $service->id])
            ->with('success', 'Usługa została zaktualizowana.');
    }

    public function deactivate(int $id)
    {
        $service = Service::findOrFail($id);

        $service->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Usługa została dezaktywowana.');
    }
}
