<?php

namespace App\Services;

use App\Repositories\CertificateRepository;
use App\Repositories\UserRepository;

class CertificateService
{
    protected $certificateRepository;
    protected $userRepository;

    public function __construct(
        CertificateRepository $certificateRepository,
        UserRepository $userRepository
    ) {
        $this->certificateRepository = $certificateRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get user's certificates
     */
    public function getMyCertificates(int $userId): array
    {
        $certificates = $this->certificateRepository->getByUserId($userId);

        $certificates = $certificates->map(function ($cert) {
            return [
                'id' => $cert->id,
                'kelas_id' => $cert->kelas_id,
                'certificate_number' => $cert->certificate_number,
                'file_path' => $cert->file_path,
                'issued_at' => $cert->issued_at,
                'created_at' => $cert->created_at,
                'updated_at' => $cert->updated_at,
                'kelas' => [
                    'id' => $cert->kelas_id,
                    'name' => $cert->kelas_name,
                    'slug' => $cert->kelas_slug,
                    'description' => $cert->kelas_description,
                ],
            ];
        });

        return [
            'success' => true,
            'data' => $certificates,
        ];
    }

    /**
     * Get single certificate
     */
    public function getCertificate(int $certificateId, int $userId): array
    {
        $certificate = $this->certificateRepository->getWithKelas($certificateId, $userId);

        if (!$certificate) {
            return [
                'success' => false,
                'message' => 'Sertifikat tidak ditemukan',
            ];
        }

        return [
            'success' => true,
            'data' => [
                'id' => $certificate->id,
                'kelas_id' => $certificate->kelas_id,
                'certificate_number' => $certificate->certificate_number,
                'file_path' => $certificate->file_path,
                'issued_at' => $certificate->issued_at,
                'created_at' => $certificate->created_at,
                'updated_at' => $certificate->updated_at,
                'kelas' => [
                    'id' => $certificate->kelas_id,
                    'name' => $certificate->kelas_name,
                    'slug' => $certificate->kelas_slug,
                    'description' => $certificate->kelas_description,
                ],
            ],
        ];
    }

    /**
     * Get certificate by kelas
     */
    public function getCertificateByKelas(int $userId, int $kelasId): array
    {
        $certificate = $this->certificateRepository->getByUserAndKelas($userId, $kelasId);

        if (!$certificate) {
            return [
                'success' => false,
                'message' => 'Sertifikat tidak ditemukan. Selesaikan kelas terlebih dahulu.',
            ];
        }

        return [
            'success' => true,
            'data' => [
                'id' => $certificate->id,
                'kelas_id' => $certificate->kelas_id,
                'certificate_number' => $certificate->certificate_number,
                'file_path' => $certificate->file_path,
                'issued_at' => $certificate->issued_at,
                'created_at' => $certificate->created_at,
                'updated_at' => $certificate->updated_at,
                'kelas' => [
                    'id' => $certificate->kelas_id,
                    'name' => $certificate->kelas_name,
                    'slug' => $certificate->kelas_slug,
                    'description' => $certificate->kelas_description,
                ],
            ],
        ];
    }
}

