<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\ProgresBelajar;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class ProgresBelajarController extends Controller
{
    /**
     * Tandai materi sebagai selesai
     */
    public function markCompleted(Materi $materi): RedirectResponse
    {
        // Pastikan user adalah Peserta
        if (!auth()->user()->isPeserta()) {
            abort(403, 'Hanya Peserta yang dapat menandai materi sebagai selesai.');
        }

        $progres = ProgresBelajar::firstOrCreate(
            [
                'user_id' => auth()->id(),
                'materi_id' => $materi->id,
            ],
            [
                'is_completed' => false,
            ]
        );

        $progres->markAsCompleted();

        return back()->with('success', 'Materi berhasil ditandai sebagai selesai!');
    }

    /**
     * Tandai materi sebagai belum selesai
     */
    public function markIncomplete(Materi $materi): RedirectResponse
    {
        if (!auth()->user()->isPeserta()) {
            abort(403, 'Hanya Peserta yang dapat mengubah status progres.');
        }

        $progres = ProgresBelajar::where('user_id', auth()->id())
            ->where('materi_id', $materi->id)
            ->first();

        if ($progres) {
            $progres->markAsIncomplete();
        }

        return back()->with('success', 'Status progres telah diubah.');
    }
}
