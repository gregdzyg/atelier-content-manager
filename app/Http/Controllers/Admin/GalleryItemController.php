<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryItemController extends Controller
{
    private array $messages = [
        'title.string' => 'Tytuł musi być tekstem.',
        'title.max' => 'Tytuł może mieć maksymalnie 255 znaków.',
        'description.string' => 'Opis musi być tekstem.',
        'image_path.required' => 'Ścieżka do zdjęcia jest wymagana.',
        'image_path.string' => 'Ścieżka do zdjęcia musi być tekstem.',
        'image_path.max' => 'Ścieżka do zdjęcia może mieć maksymalnie 255 znaków.',
        'display_order.integer' => 'Kolejność wyświetlania musi być liczbą całkowitą.',
        'display_order.min' => 'Kolejność wyświetlania nie może być ujemna.',
    ];

    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = GalleryItem::where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('description', 'like', "%$search%")
                    ->orWhere('image_path', 'like', "%$search%");
            });
        }

        $galleryItems = $query
            ->orderBy('display_order')
            ->orderBy('title')
            ->get();

        return view('admin.gallery-items.index', [
            'galleryItems' => $galleryItems,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $galleryItem = GalleryItem::findOrFail($id);

        return view('admin.gallery-items.details', [
            'galleryItem' => $galleryItem,
        ]);
    }

    public function create()
    {
        return view('admin.gallery-items.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'required|string|max:255',
            'display_order' => 'nullable|integer|min:0',
        ], $this->messages);

        $validated['display_order'] = $validated['display_order'] ?? 0;

        $galleryItem = GalleryItem::create($validated);

        return redirect()
            ->route('admin.gallery-items.details', ['id' => $galleryItem->id])
            ->with('success', 'Element galerii został dodany.');
    }

    public function edit(int $id)
    {
        $galleryItem = GalleryItem::findOrFail($id);

        return view('admin.gallery-items.edit', [
            'galleryItem' => $galleryItem,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $galleryItem = GalleryItem::findOrFail($id);

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_path' => 'required|string|max:255',
            'display_order' => 'nullable|integer|min:0',
        ], $this->messages);

        $validated['display_order'] = $validated['display_order'] ?? 0;

        $galleryItem->update($validated);

        return redirect()
            ->route('admin.gallery-items.details', ['id' => $galleryItem->id])
            ->with('success', 'Element galerii został zaktualizowany.');
    }

    public function deactivate(int $id)
    {
        $galleryItem = GalleryItem::findOrFail($id);

        $galleryItem->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.gallery-items.index')
            ->with('success', 'Element galerii został dezaktywowany.');
    }
}
