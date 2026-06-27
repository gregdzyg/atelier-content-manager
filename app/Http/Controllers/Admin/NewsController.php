<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\NewsService;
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

    public function __construct(private NewsService $newsService)
    {
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $news = $this->newsService->getWithSearch($search);

        return view('admin.news.index', [
            'news' => $news,
            'search' => $search,
        ]);
    }

    public function details(int $id)
    {
        $newsItem = $this->newsService->getById($id);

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

        $newsItem = $this->newsService->create($validated);

        return redirect()
            ->route('admin.news.details', ['id' => $newsItem->id])
            ->with('success', 'Aktualność została dodana.');
    }

    public function edit(int $id)
    {
        $newsItem = $this->newsService->getById($id);

        return view('admin.news.edit', [
            'newsItem' => $newsItem,
        ]);
    }

    public function update(Request $request, int $id)
    {
        $newsItem = $this->newsService->getById($id);

        $validated = $request->validate([
            'image_path' => 'nullable|string|max:255',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ], $this->messages);

        $validated['is_published'] = $request->boolean('is_published');

        $newsItem = $this->newsService->update($id, $validated);

        return redirect()
            ->route('admin.news.details', ['id' => $newsItem->id])
            ->with('success', 'Aktualność została zaktualizowana.');
    }

    public function deactivate(int $id)
    {
        $this->newsService->deactivate($id);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Aktualność została dezaktywowana.');
    }
}
