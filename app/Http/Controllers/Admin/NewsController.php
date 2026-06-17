<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    private array $messages = [
        'image_path.string' => 'Ścieżka do zdjęcia musi być tekstem.',
        'image_path.max' => 'Ścieżka do zdjęcia może mieć maksymalnie 255 znaków.',
        'title.required' => 'Tytuł aktualności jest wymagany.',
        'title.string' => 'Tytuł aktualności musi być tekstem.',
        'title.max' => 'Tytuł aktualności może mieć maksymalnie 255 znaków.',
        'content.required' => 'Treść aktualności jest wymagana.',
        'content.string' => 'Treść aktualności musi być tekstem.',
    ];

    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = News::where('is_active', true);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                    ->orWhere('content', 'like', "%$search%");
            });
        }

        $news = $query->orderByDesc('created_at')->get();

        return view('admin.news.index', [
            'news' => $news,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $newsItem = News::findOrFail($id);

        return view('admin.news.details', [
            'newsItem' => $newsItem,
        ]);
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'image_path' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ], $this->messages);

        $validated['is_published'] = $request->boolean('is_published');

        $newsItem = News::create($validated);

        return redirect()
            ->route('admin.news.details', ['id' => $newsItem->id])
            ->with('success', 'Aktualność została dodana.');
    }

    public function edit(int $id)
    {
        $newsItem = News::findOrFail($id);

        return view('admin.news.edit', [
            'newsItem' => $newsItem,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $newsItem = News::findOrFail($id);

        $validated = $request->validate([
            'image_path' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ], $this->messages);

        $validated['is_published'] = $request->boolean('is_published');

        $newsItem->update($validated);

        return redirect()
            ->route('admin.news.details', ['id' => $newsItem->id])
            ->with('success', 'Aktualność została zaktualizowana.');
    }

    public function deactivate(int $id)
    {
        $newsItem = News::findOrFail($id);

        $newsItem->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Aktualność została dezaktywowana.');
    }
}
