<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\MateriService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MateriController extends Controller
{
    protected $materiService;

    public function __construct(MateriService $materiService)
    {
        $this->materiService = $materiService;
    }

    /**
     * Menampilkan daftar materi yang published
     */
    public function index(): Response
    {
        $materis = $this->materiService->getPublishedMateris();

        return Inertia::render('Materi/Index', [
            'materis' => $materis,
        ]);
    }

    /**
     * Menampilkan detail materi berdasarkan slug
     */
    public function show(string $slug, Request $request): Response
    {
        $userId = auth()->id();
        $result = $this->materiService->getBySlug($slug, $userId);

        if (!$result) {
            abort(404);
        }

        $materi = $result['materi'];
        $progres = $result['progres'];

        // Check if materi is published (admin can see unpublished)
        if (!$materi->is_published && !auth()->user()?->isAdmin()) {
            abort(404);
        }

        return Inertia::render('Materi/Show', [
            'materi' => $materi,
            'progres' => $progres,
        ]);
    }
}

