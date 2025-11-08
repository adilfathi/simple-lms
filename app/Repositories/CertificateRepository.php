<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class CertificateRepository extends BaseRepository
{
    protected $table = 'certificates';

    /**
     * Get certificates by user
     */
    public function getByUserId(int $userId)
    {
        return DB::table($this->table . ' as c')
            ->join('kelas as k', 'c.kelas_id', '=', 'k.id')
            ->where('c.user_id', $userId)
            ->select(
                'c.id',
                'c.kelas_id',
                'c.certificate_number',
                'c.file_path',
                'c.issued_at',
                'c.created_at',
                'c.updated_at',
                'k.name as kelas_name',
                'k.slug as kelas_slug',
                'k.description as kelas_description'
            )
            ->orderBy('c.issued_at', 'desc')
            ->get();
    }

    /**
     * Get certificate by user and kelas
     */
    public function getByUserAndKelas(int $userId, int $kelasId)
    {
        return DB::table($this->table . ' as c')
            ->join('kelas as k', 'c.kelas_id', '=', 'k.id')
            ->where('c.user_id', $userId)
            ->where('c.kelas_id', $kelasId)
            ->select(
                'c.id',
                'c.kelas_id',
                'c.certificate_number',
                'c.file_path',
                'c.issued_at',
                'c.created_at',
                'c.updated_at',
                'k.name as kelas_name',
                'k.slug as kelas_slug',
                'k.description as kelas_description'
            )
            ->first();
    }

    /**
     * Get certificate with kelas
     */
    public function getWithKelas(int $id, int $userId)
    {
        return DB::table($this->table . ' as c')
            ->join('kelas as k', 'c.kelas_id', '=', 'k.id')
            ->where('c.id', $id)
            ->where('c.user_id', $userId)
            ->select(
                'c.id',
                'c.kelas_id',
                'c.certificate_number',
                'c.file_path',
                'c.issued_at',
                'c.created_at',
                'c.updated_at',
                'k.name as kelas_name',
                'k.slug as kelas_slug',
                'k.description as kelas_description'
            )
            ->first();
    }

    /**
     * Create certificate
     */
    public function createCertificate(int $userId, int $kelasId, string $certificateNumber): int
    {
        return DB::table($this->table)->insertGetId([
            'user_id' => $userId,
            'kelas_id' => $kelasId,
            'certificate_number' => $certificateNumber,
            'issued_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Check if certificate exists
     */
    public function existsByUserAndKelas(int $userId, int $kelasId): bool
    {
        return DB::table($this->table)
            ->where('user_id', $userId)
            ->where('kelas_id', $kelasId)
            ->exists();
    }

    /**
     * Generate unique certificate number
     */
    public function generateCertificateNumber(): string
    {
        do {
            $number = 'CERT-' . strtoupper(uniqid());
        } while ($this->certificateNumberExists($number));

        return $number;
    }

    /**
     * Check if certificate number exists
     */
    private function certificateNumberExists(string $number): bool
    {
        return DB::table($this->table)
            ->where('certificate_number', $number)
            ->exists();
    }
}

