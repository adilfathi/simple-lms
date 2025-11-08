<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\ProgresBelajar;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MateriController extends Controller
{
    /**
     * Menampilkan daftar materi yang published
     */
    public function index(): Response
    {
        $materis = Materi::published()->with('tags')->latest()->get();

        return Inertia::render('Materi/Index', [
            'materis' => $materis,
        ]);
    }

    /**
     * Menampilkan detail materi berdasarkan slug
     */
    public function show(Materi $materi, Request $request): Response
    {
        // Pastikan hanya materi yang published yang bisa dilihat
        if (!$materi->is_published && !auth()->user()?->isAdmin()) {
            abort(404);
        }

        $progres = null;
        if (auth()->check() && auth()->user()->isPeserta()) {
            $progres = ProgresBelajar::where('user_id', auth()->id())
                ->where('materi_id', $materi->id)
                ->first();
        }

        $materi->load('tags');

        return Inertia::render('Materi/Show', [
            'materi' => $materi,
            'progres' => $progres,
        ]);
    }
}
