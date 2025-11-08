<?php

namespace App\Services;

use App\Repositories\KelasRepository;
use App\Repositories\UserKelasRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    protected $userKelasRepository;
    protected $kelasRepository;
    protected $userRepository;

    public function __construct(
        UserKelasRepository $userKelasRepository,
        KelasRepository $kelasRepository,
        UserRepository $userRepository
    ) {
        $this->userKelasRepository = $userKelasRepository;
        $this->kelasRepository = $kelasRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get available classes for enrollment
     */
    public function getAvailableClasses(int $userId): array
    {
        $user = $this->userRepository->find($userId);

        if (!$user || $user->role !== 'peserta') {
            return [
                'success' => false,
                'message' => 'User tidak ditemukan atau bukan peserta',
            ];
        }

        // Get active enrollment
        $activeEnrollment = $this->userKelasRepository->getActiveEnrollment($userId);

        // Get all active classes
        $availableClasses = $this->kelasRepository->getActive();

        // Get materis count
        $kelasIds = $availableClasses->pluck('id')->toArray();
        $materisCount = $this->kelasRepository->getMaterisCountBatch($kelasIds);

        // Get enrollment status
        $enrollments = $this->userKelasRepository->getEnrollmentStatusBatch($userId, $kelasIds);

        $availableClasses = $availableClasses->map(function ($kelas) use ($activeEnrollment, $materisCount, $enrollments) {
            $enrollment = $enrollments[$kelas->id] ?? null;
            $canEnroll = !$activeEnrollment || ($enrollment && $enrollment->status === 'completed');

            return [
                'id' => $kelas->id,
                'name' => $kelas->name,
                'slug' => $kelas->slug,
                'description' => $kelas->description,
                'total_materi' => $materisCount[$kelas->id] ?? 0,
                'enrollment_status' => $enrollment ? $enrollment->status : null,
                'can_enroll' => $canEnroll,
                'is_completed' => $enrollment && $enrollment->status === 'completed',
            ];
        });

        return [
            'success' => true,
            'data' => [
                'available_classes' => $availableClasses,
                'active_enrollment' => $activeEnrollment ? [
                    'kelas_id' => $activeEnrollment->kelas_id,
                    'kelas_name' => $activeEnrollment->kelas_name,
                    'status' => $activeEnrollment->status,
                ] : null,
            ],
        ];
    }

    /**
     * Enroll user to kelas
     */
    public function enroll(int $userId, int $kelasId): array
    {
        $user = $this->userRepository->find($userId);

        if (!$user || $user->role !== 'peserta') {
            return [
                'success' => false,
                'message' => 'Hanya peserta yang dapat enroll ke kelas',
            ];
        }

        // Check if user has active enrollment
        $activeEnrollment = $this->userKelasRepository->getActiveEnrollment($userId);
        if ($activeEnrollment && $activeEnrollment->status !== 'completed') {
            return [
                'success' => false,
                'message' => 'Anda sedang mengikuti kelas lain. Selesaikan kelas tersebut terlebih dahulu.',
                'data' => [
                    'active_enrollment' => [
                        'kelas_id' => $activeEnrollment->kelas_id,
                        'kelas_name' => $activeEnrollment->kelas_name,
                        'status' => $activeEnrollment->status,
                    ],
                ],
            ];
        }

        // Check if kelas is active
        $kelas = $this->kelasRepository->find($kelasId);
        if (!$kelas || !$kelas->is_active) {
            return [
                'success' => false,
                'message' => 'Kelas tidak ditemukan atau tidak aktif',
            ];
        }

        // Check if already enrolled
        $existingEnrollment = $this->userKelasRepository->getByUserAndKelas($userId, $kelasId);

        if ($existingEnrollment) {
            if ($existingEnrollment->status === 'completed') {
                return [
                    'success' => false,
                    'message' => 'Anda sudah menyelesaikan kelas ini',
                ];
            }

            // Re-enroll
            $this->userKelasRepository->updateStatus($existingEnrollment->id, 'enrolled');
            $enrollment = $this->userKelasRepository->find($existingEnrollment->id);

            return [
                'success' => true,
                'message' => 'Berhasil enroll ke kelas',
                'data' => $enrollment,
            ];
        }

        // Create new enrollment
        $enrollmentId = $this->userKelasRepository->createEnrollment($userId, $kelasId);
        $enrollment = $this->userKelasRepository->find($enrollmentId);

        return [
            'success' => true,
            'message' => 'Berhasil enroll ke kelas',
            'data' => $enrollment,
        ];
    }

    /**
     * Get user enrollments
     */
    public function getUserEnrollments(int $userId): array
    {
        $enrollments = $this->userKelasRepository->getByUserId($userId);

        // Get materis count
        $kelasIds = $enrollments->pluck('kelas_id')->toArray();
        $materisCount = $this->kelasRepository->getMaterisCountBatch($kelasIds);

        $enrollments = $enrollments->map(function ($enrollment) use ($materisCount) {
            $enrollment->kelas = [
                'id' => $enrollment->kelas_id,
                'name' => $enrollment->kelas_name,
                'slug' => $enrollment->kelas_slug,
                'description' => $enrollment->kelas_description,
                'total_materi' => $materisCount[$enrollment->kelas_id] ?? 0,
            ];
            unset($enrollment->kelas_id, $enrollment->kelas_name, $enrollment->kelas_slug, $enrollment->kelas_description);
            return $enrollment;
        });

        return [
            'success' => true,
            'data' => $enrollments,
        ];
    }

    /**
     * Get active enrollment with progress
     */
    public function getActiveEnrollment(int $userId): array
    {
        $activeEnrollment = $this->userKelasRepository->getActiveEnrollment($userId);

        if (!$activeEnrollment) {
            return [
                'success' => false,
                'message' => 'Tidak ada enrollment aktif',
            ];
        }

        // Get materis in kelas using Repository
        $materis = $this->kelasRepository->getMaterisByKelas($activeEnrollment->kelas_id);

        // Get progress using Repository
        $progress = $this->progresBelajarRepository->getByUserId($userId, $activeEnrollment->kelas_id);

        $totalMateri = $materis->count();
        $completedMateri = $progress->where('is_completed', true)->count();
        $percentage = $totalMateri > 0 ? round(($completedMateri / $totalMateri) * 100, 2) : 0;

        // Map progress to materis
        $progressMap = $progress->keyBy('materi_id');
        $materiProgressList = $materis->map(function ($materi) use ($progressMap) {
            $prog = $progressMap->get($materi->id);
            return [
                'id' => $materi->id,
                'title' => $materi->title,
                'slug' => $materi->slug,
                'is_completed' => $prog ? (bool)$prog->is_completed : false,
            ];
        });

        return [
            'success' => true,
            'data' => [
                'enrollment' => [
                    'id' => $activeEnrollment->id,
                    'kelas_id' => $activeEnrollment->kelas_id,
                    'status' => $activeEnrollment->status,
                    'enrolled_at' => $activeEnrollment->enrolled_at,
                    'completed_at' => $activeEnrollment->completed_at,
                    'kelas' => [
                        'id' => $activeEnrollment->kelas_id,
                        'name' => $activeEnrollment->kelas_name,
                        'slug' => $activeEnrollment->kelas_slug,
                        'description' => $activeEnrollment->kelas_description,
                    ],
                ],
                'progress' => [
                    'total_materi' => $totalMateri,
                    'completed' => $completedMateri,
                    'in_progress' => $totalMateri - $completedMateri,
                    'percentage' => $percentage,
                ],
                'materi_progress' => $materiProgressList,
            ],
        ];
    }
}

