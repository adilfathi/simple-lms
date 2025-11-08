<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class ProgresBelajarRepository extends BaseRepository
{
    protected $table = 'progres_belajars';

    /**
     * Get progress with related data
     */
    public function getWithRelations(array $filters = [], int $perPage = 15)
    {
        $query = DB::table($this->table . ' as pb')
            ->leftJoin('users as u', 'pb.user_id', '=', 'u.id')
            ->leftJoin('materis as m', 'pb.materi_id', '=', 'm.id')
            ->leftJoin('kelas as k', 'pb.kelas_id', '=', 'k.id')
            ->select(
                'pb.id',
                'pb.user_id',
                'pb.materi_id',
                'pb.kelas_id',
                'pb.is_completed',
                'pb.created_at',
                'pb.updated_at',
                'u.name as user_name',
                'u.email as user_email',
                'm.title as materi_title',
                'm.slug as materi_slug',
                'k.name as kelas_name',
                'k.slug as kelas_slug'
            );

        if (isset($filters['id'])) {
            $query->where('pb.id', $filters['id']);
        }

        if (isset($filters['user_id'])) {
            $query->where('pb.user_id', $filters['user_id']);
        }

        if (isset($filters['kelas_id'])) {
            $query->where('pb.kelas_id', $filters['kelas_id']);
        }

        if (isset($filters['materi_id'])) {
            $query->where('pb.materi_id', $filters['materi_id']);
        }

        if (isset($filters['is_completed'])) {
            $query->where('pb.is_completed', $filters['is_completed']);
        }

        if ($perPage > 0) {
            return $query->orderBy('pb.created_at', 'desc')->paginate($perPage);
        } else {
            return $query->orderBy('pb.created_at', 'desc')->get();
        }
    }

    /**
     * Get progress by user
     */
    public function getByUserId(int $userId, ?int $kelasId = null)
    {
        $query = DB::table($this->table . ' as pb')
            ->leftJoin('materis as m', 'pb.materi_id', '=', 'm.id')
            ->leftJoin('kelas as k', 'pb.kelas_id', '=', 'k.id')
            ->where('pb.user_id', $userId)
            ->select(
                'pb.id',
                'pb.materi_id',
                'pb.kelas_id',
                'pb.is_completed',
                'pb.created_at',
                'pb.updated_at',
                'm.title as materi_title',
                'm.slug as materi_slug',
                'k.name as kelas_name',
                'k.slug as kelas_slug'
            );

        if ($kelasId) {
            $query->where('pb.kelas_id', $kelasId);
        }

        return $query->orderBy('pb.created_at', 'desc')->get();
    }

    /**
     * Get progress by kelas
     */
    public function getByKelasId(int $kelasId)
    {
        return DB::table($this->table . ' as pb')
            ->leftJoin('users as u', 'pb.user_id', '=', 'u.id')
            ->leftJoin('materis as m', 'pb.materi_id', '=', 'm.id')
            ->where('pb.kelas_id', $kelasId)
            ->select(
                'pb.id',
                'pb.user_id',
                'pb.materi_id',
                'pb.is_completed',
                'pb.created_at',
                'pb.updated_at',
                'u.name as user_name',
                'u.email as user_email',
                'm.title as materi_title',
                'm.slug as materi_slug'
            )
            ->orderBy('pb.created_at', 'desc')
            ->get();
    }

    /**
     * Get progress by user, materi, and kelas
     */
    public function getByUserMateriKelas(int $userId, int $materiId, int $kelasId = null)
    {
        $query = DB::table($this->table)
            ->where('user_id', $userId)
            ->where('materi_id', $materiId);
            
        if ($kelasId !== null) {
            $query->where('kelas_id', $kelasId);
        }
        
        return $query->first();
    }

    /**
     * Get progress by user and materi (without kelas filter)
     */
    public function getByUserAndMateri(int $userId, int $materiId)
    {
        return DB::table($this->table)
            ->where('user_id', $userId)
            ->where('materi_id', $materiId)
            ->first();
    }

    /**
     * Create or update progress
     */
    public function createOrUpdate(int $userId, int $materiId, int $kelasId, bool $isCompleted): int
    {
        $existing = $this->getByUserMateriKelas($userId, $materiId, $kelasId);

        if ($existing) {
            DB::table($this->table)
                ->where('id', $existing->id)
                ->update([
                    'is_completed' => $isCompleted,
                    'updated_at' => now(),
                ]);
            return $existing->id;
        }

        return DB::table($this->table)->insertGetId([
            'user_id' => $userId,
            'materi_id' => $materiId,
            'kelas_id' => $kelasId,
            'is_completed' => $isCompleted,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get completed count for user and kelas
     */
    public function getCompletedCount(int $userId, int $kelasId): int
    {
        return DB::table($this->table)
            ->where('user_id', $userId)
            ->where('kelas_id', $kelasId)
            ->where('is_completed', true)
            ->count();
    }

    /**
     * Get progress statistics for user
     */
    public function getStatsByUserId(int $userId, ?int $kelasId = null): array
    {
        $query = DB::table($this->table)
            ->where('user_id', $userId);

        if ($kelasId) {
            $query->where('kelas_id', $kelasId);
        }

        $total = $query->count();
        $completed = (clone $query)->where('is_completed', true)->count();

        return [
            'total' => $total,
            'completed' => $completed,
            'in_progress' => $total - $completed,
        ];
    }
}

