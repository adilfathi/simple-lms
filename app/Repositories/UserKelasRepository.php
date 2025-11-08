<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class UserKelasRepository extends BaseRepository
{
    protected $table = 'user_kelas';

    /**
     * Get active enrollment for user
     */
    public function getActiveEnrollment(int $userId)
    {
        return DB::table($this->table . ' as uk')
            ->join('kelas as k', 'uk.kelas_id', '=', 'k.id')
            ->where('uk.user_id', $userId)
            ->whereIn('uk.status', ['enrolled', 'in_progress'])
            ->select(
                'uk.id',
                'uk.kelas_id',
                'uk.status',
                'uk.enrolled_at',
                'uk.completed_at',
                'k.name as kelas_name',
                'k.slug as kelas_slug',
                'k.description as kelas_description'
            )
            ->orderBy('uk.enrolled_at', 'desc')
            ->first();
    }

    /**
     * Get all enrollments for user
     */
    public function getByUserId(int $userId)
    {
        return DB::table($this->table . ' as uk')
            ->join('kelas as k', 'uk.kelas_id', '=', 'k.id')
            ->where('uk.user_id', $userId)
            ->select(
                'uk.id',
                'uk.kelas_id',
                'uk.status',
                'uk.enrolled_at',
                'uk.completed_at',
                'uk.created_at',
                'uk.updated_at',
                'k.name as kelas_name',
                'k.slug as kelas_slug',
                'k.description as kelas_description'
            )
            ->orderBy('uk.enrolled_at', 'desc')
            ->get();
    }

    /**
     * Get enrollment by user and kelas
     */
    public function getByUserAndKelas(int $userId, int $kelasId)
    {
        return DB::table($this->table)
            ->where('user_id', $userId)
            ->where('kelas_id', $kelasId)
            ->first();
    }

    /**
     * Get enrollment status for multiple kelas (batch)
     */
    public function getEnrollmentStatusBatch(int $userId, array $kelasIds): array
    {
        return DB::table($this->table)
            ->where('user_id', $userId)
            ->whereIn('kelas_id', $kelasIds)
            ->select('kelas_id', 'status')
            ->get()
            ->keyBy('kelas_id')
            ->toArray();
    }

    /**
     * Create enrollment
     */
    public function createEnrollment(int $userId, int $kelasId, string $status = 'enrolled'): int
    {
        return DB::table($this->table)->insertGetId([
            'user_id' => $userId,
            'kelas_id' => $kelasId,
            'status' => $status,
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update enrollment status
     */
    public function updateStatus(int $enrollmentId, string $status, ?string $completedAt = null): bool
    {
        $data = [
            'status' => $status,
            'updated_at' => now(),
        ];

        if ($status === 'completed' && $completedAt) {
            $data['completed_at'] = $completedAt;
        }

        return DB::table($this->table)
            ->where('id', $enrollmentId)
            ->update($data);
    }

    /**
     * Mark enrollment as completed
     */
    public function markAsCompleted(int $enrollmentId): bool
    {
        return $this->updateStatus($enrollmentId, 'completed', now()->toDateTimeString());
    }

    /**
     * Check if user has active enrollment
     */
    public function hasActiveEnrollment(int $userId): bool
    {
        return DB::table($this->table)
            ->where('user_id', $userId)
            ->whereIn('status', ['enrolled', 'in_progress'])
            ->exists();
    }
}

