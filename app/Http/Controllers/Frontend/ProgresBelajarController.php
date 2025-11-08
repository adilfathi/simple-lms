<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\ProgresBelajarService;
use App\Services\MateriService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class ProgresBelajarController extends Controller
{
    protected $progresBelajarService;
    protected $materiService;

    public function __construct(
        ProgresBelajarService $progresBelajarService,
        MateriService $materiService
    ) {
        $this->progresBelajarService = $progresBelajarService;
        $this->materiService = $materiService;
    }

    /**
     * Tandai materi sebagai selesai
     */
    public function markCompleted(string $slug): RedirectResponse
    {
        // Get materi via Service (not Repository directly)
        $result = $this->materiService->getBySlug($slug, Auth::id());
        
        if (!$result || !$result['materi']) {
            abort(404);
        }
        
        $materiData = $result['materi'];

        // Call Service untuk mark completed
        $progressResult = $this->progresBelajarService->markCompleted(Auth::id(), $materiData->id);

        if (!$progressResult['success']) {
            return back()->with('error', $progressResult['message']);
        }

        return back()->with('success', 'Materi berhasil ditandai sebagai selesai!');
    }

    /**
     * Tandai materi sebagai belum selesai
     */
    public function markIncomplete(string $slug): RedirectResponse
    {
        // Get materi via Service (not Repository directly)
        $result = $this->materiService->getBySlug($slug, Auth::id());
        
        if (!$result || !$result['materi']) {
            abort(404);
        }
        
        $materiData = $result['materi'];

        // Call Service untuk mark incomplete
        $progressResult = $this->progresBelajarService->markIncomplete(Auth::id(), $materiData->id);

        if (!$progressResult['success']) {
            return back()->with('error', $progressResult['message']);
        }

        return back()->with('success', 'Status progres telah diubah.');
    }
}
