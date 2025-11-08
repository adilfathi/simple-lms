<?php

namespace App\Services;

use App\Repositories\KelasRepository;
use Illuminate\Support\Facades\DB;

class KelasService
{
    protected $kelasRepository;

    public function __construct(KelasRepository $kelasRepository)
    {
        $this->kelasRepository = $kelasRepository;
    }

    /**
     * Get all kelas
     */
    public function getAll(array $filters = [])
    {
        return $this->kelasRepository->getAllWithMateris($filters);
    }

    /**
     * Get kelas by ID
     */
    public function getById(int $id)
    {
        return $this->kelasRepository->getWithMateris($id);
    }

    /**
     * Create kelas
     */
    public function create(array $data): array
    {
        $kelasData = [
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'order' => $data['order'] ?? 0,
            'is_active' => $data['is_active'] ?? true,
        ];

        $materiIds = $data['materi_ids'] ?? [];

        $kelasId = $this->kelasRepository->createWithMateris($kelasData, $materiIds);

        return [
            'success' => true,
            'data' => $this->kelasRepository->getWithMateris($kelasId),
        ];
    }

    /**
     * Update kelas
     */
    public function update(int $id, array $data): array
    {
        $kelas = $this->kelasRepository->find($id);

        if (!$kelas) {
            return [
                'success' => false,
                'message' => 'Kelas tidak ditemukan',
            ];
        }

        $kelasData = [];
        if (isset($data['name'])) {
            $kelasData['name'] = $data['name'];
        }
        if (isset($data['description'])) {
            $kelasData['description'] = $data['description'];
        }
        if (isset($data['order'])) {
            $kelasData['order'] = $data['order'];
        }
        if (isset($data['is_active'])) {
            $kelasData['is_active'] = $data['is_active'];
        }

        $materiIds = isset($data['materi_ids']) ? $data['materi_ids'] : null;

        $this->kelasRepository->updateWithMateris($id, $kelasData, $materiIds);

        return [
            'success' => true,
            'data' => $this->kelasRepository->getWithMateris($id),
        ];
    }

    /**
     * Delete kelas
     */
    public function delete(int $id): array
    {
        $kelas = $this->kelasRepository->find($id);

        if (!$kelas) {
            return [
                'success' => false,
                'message' => 'Kelas tidak ditemukan',
            ];
        }

        DB::beginTransaction();
        try {
            // Delete related records
            DB::table('kelas_materi')->where('kelas_id', $id)->delete();
            $this->kelasRepository->delete($id);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Kelas berhasil dihapus',
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => false,
                'message' => 'Gagal menghapus kelas: ' . $e->getMessage(),
            ];
        }
    }
}

