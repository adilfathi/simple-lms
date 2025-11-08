<?php

namespace App\Http\Controllers\Frontend\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\MateriService;
use App\Repositories\TagRepository;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MateriController extends Controller
{
    protected $materiService;
    protected $tagRepository;

    public function __construct(MateriService $materiService, TagRepository $tagRepository)
    {
        $this->materiService = $materiService;
        $this->tagRepository = $tagRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        $materis = $this->materiService->getAll();

        return Inertia::render('Admin/Materi/Index', [
            'materis' => $materis,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        $tags = $this->tagRepository->getAllOrdered();

        return Inertia::render('Admin/Materi/Create', [
            'tags' => $tags,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
            'is_published' => 'boolean',
        ]);

        $result = $this->materiService->create($validated);

        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): Response
    {
        $materi = $this->materiService->getById($id);

        if (!$materi) {
            abort(404);
        }

        return Inertia::render('Admin/Materi/Show', [
            'materi' => $materi,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): Response
    {
        $materi = $this->materiService->getById($id);

        if (!$materi) {
            abort(404);
        }

        $tags = $this->tagRepository->getAllOrdered();

        return Inertia::render('Admin/Materi/Edit', [
            'materi' => $materi,
            'tags' => $tags,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'tags' => 'nullable|array',
            'tags.*' => 'string',
            'is_published' => 'boolean',
        ]);

        $result = $this->materiService->update($id, $validated);

        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $result = $this->materiService->delete($id);

        if (!$result['success']) {
            return back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('admin.materi.index')
            ->with('success', 'Materi berhasil dihapus!');
    }

    /**
     * Upload image from editor
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $result = $this->materiService->uploadImage($request->file('image'));

        if (!$result['success']) {
            return response()->json(['error' => $result['message']], 400);
        }

        return response()->json(['url' => $result['url']]);
    }
}

