<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\ProgresBelajarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgresBelajarController extends Controller
{
    protected $progresBelajarService;

    public function __construct(ProgresBelajarService $progresBelajarService)
    {
        $this->progresBelajarService = $progresBelajarService;
    }

    /**
     * Get all progress belajar dengan filter
     */
    public function index(Request $request): JsonResponse
    {
        $filters = [];
        if ($request->has('user_id')) {
            $filters['user_id'] = $request->user_id;
        }
        if ($request->has('kelas_id')) {
            $filters['kelas_id'] = $request->kelas_id;
        }
        if ($request->has('materi_id')) {
            $filters['materi_id'] = $request->materi_id;
        }
        if ($request->has('is_completed')) {
            $filters['is_completed'] = $request->boolean('is_completed');
        }

        $perPage = $request->get('per_page', 15);
        $result = $this->progresBelajarService->getAll($filters, $perPage);

        return response()->json($result);
    }

    /**
     * Get progress by user
     */
    public function showByUser($userId): JsonResponse
    {
        $result = $this->progresBelajarService->getByUserId($userId);

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }

    /**
     * Get progress by kelas
     */
    public function showByKelas($kelasId): JsonResponse
    {
        $result = $this->progresBelajarService->getByKelasId($kelasId);

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }
}
