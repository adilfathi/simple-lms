<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\KelasService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    protected $kelasService;

    public function __construct(KelasService $kelasService)
    {
        $this->kelasService = $kelasService;
    }

    /**
     * Get all kelas
     */
    public function index(Request $request): JsonResponse
    {
        $filters = [];
        if ($request->has('is_active')) {
            $filters['is_active'] = $request->boolean('is_active');
        }

        $result = $this->kelasService->getAll($filters);

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    /**
     * Store a new kelas
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'materi_ids' => 'nullable|array',
            'materi_ids.*' => 'exists:materis,id',
        ]);

        $result = $this->kelasService->create($validated);

        if (!$result['success']) {
            return response()->json($result, 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kelas berhasil dibuat',
            'data' => $result['data'],
        ], 201);
    }

    /**
     * Get single kelas
     */
    public function show($id): JsonResponse
    {
        $kelas = $this->kelasService->getById($id);

        if (!$kelas) {
            return response()->json([
                'success' => false,
                'message' => 'Kelas tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $kelas,
        ]);
    }

    /**
     * Update kelas
     */
    public function update(Request $request, $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'is_active' => 'boolean',
            'materi_ids' => 'nullable|array',
            'materi_ids.*' => 'exists:materis,id',
        ]);

        $result = $this->kelasService->update($id, $validated);

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kelas berhasil diperbarui',
            'data' => $result['data'],
        ]);
    }

    /**
     * Delete kelas
     */
    public function destroy($id): JsonResponse
    {
        $result = $this->kelasService->delete($id);

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Kelas berhasil dihapus',
        ]);
    }
}
