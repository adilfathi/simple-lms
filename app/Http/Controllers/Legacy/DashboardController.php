<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use App\Models\ProgresBelajar;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            // Admin dashboard data
            $totalMateri = Materi::count();
            $materiPublished = Materi::where('is_published', true)->count();
            $totalPeserta = User::where('role', 'peserta')->count();

            return Inertia::render('Dashboard', [
                'stats' => [
                    'total_materi' => $totalMateri,
                    'materi_published' => $materiPublished,
                    'total_peserta' => $totalPeserta,
                ],
            ]);
        } else {
            // Peserta dashboard data
            $totalMateri = Materi::published()->count();
            $progresBelajar = ProgresBelajar::where('user_id', $user->id)
                ->with('materi')
                ->get();
            
            $materiSelesai = $progresBelajar->where('is_completed', true)->count();
            $materiBelumSelesai = $totalMateri - $materiSelesai;
            $persentaseProgress = $totalMateri > 0 
                ? round(($materiSelesai / $totalMateri) * 100, 1) 
                : 0;

            // Get recent progress (latest 5) - only completed
            $recentProgress = ProgresBelajar::where('user_id', $user->id)
                ->where('is_completed', true)
                ->with('materi')
                ->orderBy('updated_at', 'desc')
                ->limit(5)
                ->get()
                ->map(function ($progres) {
                    return [
                        'id' => $progres->id,
                        'materi' => [
                            'id' => $progres->materi->id,
                            'title' => $progres->materi->title,
                            'slug' => $progres->materi->slug,
                        ],
                        'updated_at' => $progres->updated_at,
                        'is_completed' => $progres->is_completed,
                    ];
                });

            // Get materi yang belum selesai (belum ada progres atau progres belum completed)
            $completedMateriIds = $progresBelajar
                ->where('is_completed', true)
                ->pluck('materi_id')
                ->toArray();
            
            $materiBelumDikerjakan = Materi::published()
                ->whereNotIn('id', $completedMateriIds)
                ->with('tags')
                ->latest()
                ->limit(5)
                ->get();

            return Inertia::render('Dashboard', [
                'stats' => [
                    'total_materi' => $totalMateri,
                    'materi_selesai' => $materiSelesai,
                    'materi_belum_selesai' => $materiBelumSelesai,
                    'persentase_progress' => $persentaseProgress,
                ],
                'recent_progress' => $recentProgress,
                'materi_belum_dikerjakan' => $materiBelumDikerjakan,
            ]);
        }
    }
}

