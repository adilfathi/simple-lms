<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProgresBelajarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgresBelajarController extends Controller
{
    protected $progresBelajarService;

    public function __construct(ProgresBelajarService $progresBelajarService)
    {
        $this->progresBelajarService = $progresBelajarService;
    }

    /**
     * Mark materi as completed
     */
    public function markCompleted(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'materi_id' => 'required|exists:materis,id',
        ]);

        $result = $this->progresBelajarService->markCompleted(Auth::id(), $validated['materi_id']);

        $statusCode = $result['success'] ? 200 : ($result['message'] === 'Hanya peserta yang dapat menandai materi sebagai selesai' ? 403 : 400);

        return response()->json($result, $statusCode);
    }

    /**
     * Mark materi as incomplete
     */
    public function markIncomplete(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'materi_id' => 'required|exists:materis,id',
        ]);

        $result = $this->progresBelajarService->markIncomplete(Auth::id(), $validated['materi_id']);

        $statusCode = $result['success'] ? 200 : ($result['message'] === 'Hanya peserta yang dapat mengubah status progres' ? 403 : 404);

        return response()->json($result, $statusCode);
    }

    /**
     * Get user's progress
     */
    public function myProgress(): JsonResponse
    {
        $result = $this->progresBelajarService->getMyProgress(Auth::id());

        return response()->json($result);
    }
}
