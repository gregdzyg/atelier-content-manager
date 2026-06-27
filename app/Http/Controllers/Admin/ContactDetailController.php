<?php

namespace App\Http\Controllers\Admin;
use App\Services\Admin\ContactDetailService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactDetailController extends Controller
{
    private array $messages = [
        'phone.required' => 'Telefon jest wymagany.',
        'phone.string' => 'Telefon musi być tekstem.',
        'phone.max' => 'Telefon może mieć maksymalnie 255 znaków.',
        'email.required' => 'Adres email jest wymagany.',
        'email.email' => 'Podaj poprawny adres email.',
        'email.max' => 'Adres email może mieć maksymalnie 255 znaków.',
        'email.unique' => 'Dane kontaktowe z takim adresem email już istnieją.',
        'address.required' => 'Adres jest wymagany.',
        'address.string' => 'Adres musi być tekstem.',
        'address.max' => 'Adres może mieć maksymalnie 255 znaków.',
        'instagram_url.url' => 'Podaj poprawny adres Instagram.',
        'instagram_url.max' => 'Adres Instagram może mieć maksymalnie 255 znaków.',
        'facebook_url.url' => 'Podaj poprawny adres Facebook.',
        'facebook_url.max' => 'Adres Facebook może mieć maksymalnie 255 znaków.',
        'tiktok_url.url' => 'Podaj poprawny adres TikTok.',
        'tiktok_url.max' => 'Adres TikTok może mieć maksymalnie 255 znaków.',
        'google_maps_url.url' => 'Podaj poprawny adres Google Maps.',
        'google_maps_url.max' => 'Adres Google Maps może mieć maksymalnie 255 znaków.',
        'opening_hours.required' => 'Godziny otwarcia są wymagane.',
        'opening_hours.string' => 'Godziny otwarcia muszą być tekstem.',
    ];



    public function __construct( private ContactDetailService $contactDetailService)
    {
    }


    public function index(Request $request)
    {
        $search = $request->input('search');
        $contactDetails = $this->contactDetailService->getWithSearch($search);

        return view('admin.contact-details.index', [
            'contactDetails' => $contactDetails,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $contactDetail = $this->contactDetailService->getById($id);

        return view('admin.contact-details.details', [
            'contactDetail' => $contactDetail,
        ]);
    }

    public function create()
    {
        return view('admin.contact-details.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'phone' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('contact_details'),
            ],
            'address' => 'required|string|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'google_maps_url' => 'nullable|url|max:255',
            'opening_hours' => 'required|string',
        ], $this->messages);

        $contactDetail = $this->contactDetailService->create($validated);

        return redirect()
            ->route('admin.contact-details.details', ['id' => $contactDetail->id])
            ->with('success', 'Dane kontaktowe zostały dodane.');
    }

    public function edit(int $id)
    {
        $contactDetail = $this->contactDetailService->getById($id);

        return view('admin.contact-details.edit', [
            'contactDetail' => $contactDetail,
        ]);
    }

    public function update(Request $request, int $id)
    {

        $validated = $request->validate([
            'phone' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('contact_details')->ignore($id),
            ],
            'address' => 'required|string|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'google_maps_url' => 'nullable|url|max:255',
            'opening_hours' => 'required|string',
        ], $this->messages);

        $contactDetail = $this->contactDetailService->update($id, $validated);

        return redirect()
            ->route('admin.contact-details.details', ['id' => $contactDetail->id])
            ->with('success', 'Dane kontaktowe zostały zaktualizowane.');
    }

    public function deactivate(int $id)
    {
        $this->contactDetailService->deactivate($id);

        return redirect()
            ->route('admin.contact-details.index')
            ->with('success', 'Dane kontaktowe zostały dezaktywowane.');
    }
}
