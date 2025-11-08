<?php

namespace App\Services;

use App\Repositories\ProgresBelajarRepository;
use App\Repositories\UserKelasRepository;
use App\Repositories\MateriRepository;
use App\Repositories\KelasRepository;
use App\Repositories\CertificateRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProgresBelajarService
{
    protected $progresBelajarRepository;
    protected $userKelasRepository;
    protected $materiRepository;
    protected $kelasRepository;
    protected $certificateRepository;
    protected $userRepository;

    public function __construct(
        ProgresBelajarRepository $progresBelajarRepository,
        UserKelasRepository $userKelasRepository,
        MateriRepository $materiRepository,
        KelasRepository $kelasRepository,
        CertificateRepository $certificateRepository,
        UserRepository $userRepository
    ) {
        $this->progresBelajarRepository = $progresBelajarRepository;
        $this->userKelasRepository = $userKelasRepository;
        $this->materiRepository = $materiRepository;
        $this->kelasRepository = $kelasRepository;
        $this->certificateRepository = $certificateRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get all progress with filters
     */
    public function getAll(array $filters = [], int $perPage = 15): array
    {
        try {
            $progress = $this->progresBelajarRepository->getWithRelations($filters, $perPage);

            return [
                'success' => true,
                'data' => $progress,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch progress', [
                'filters' => $filters,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'data' => [],
                'message' => 'Gagal mengambil data progress',
            ];
        }
    }

    /**
     * Get progress by user
     */
    public function getByUserId(int $userId): array
    {
        try {
            $user = $this->userRepository->getBasicInfo($userId);

            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User tidak ditemukan',
                ];
            }

            $progress = $this->progresBelajarRepository->getByUserId($userId);
            $stats = $this->progresBelajarRepository->getStatsByUserId($userId);

            return [
                'success' => true,
                'data' => [
                    'user' => $user,
                    'progress' => $progress,
                    'stats' => $stats,
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch progress by user', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal mengambil data progress',
            ];
        }
    }

    /**
     * Get progress by kelas
     */
    public function getByKelasId(int $kelasId): array
    {
        try {
            $kelas = $this->kelasRepository->getWithMateris($kelasId);

            if (!$kelas) {
                return [
                    'success' => false,
                    'message' => 'Kelas tidak ditemukan',
                ];
            }

            $progress = $this->progresBelajarRepository->getByKelasId($kelasId);

            // Calculate user stats
            $userStats = $progress->groupBy('user_id')->map(function ($userProgress) {
                return [
                    'total_materi' => $userProgress->count(),
                    'completed' => $userProgress->where('is_completed', true)->count(),
                    'in_progress' => $userProgress->where('is_completed', false)->count(),
                ];
            });

            return [
                'success' => true,
                'data' => [
                    'kelas' => $kelas,
                    'progress' => $progress,
                    'user_stats' => $userStats,
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch progress by kelas', [
                'kelas_id' => $kelasId,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal mengambil data progress',
            ];
        }
    }

    /**
     * Mark materi as completed
     */
    public function markCompleted(int $userId, int $materiId): array
    {
        try {
            $user = $this->userRepository->find($userId);

            if (!$user || $user->role !== 'peserta') {
                return [
                    'success' => false,
                    'message' => 'Hanya peserta yang dapat menandai materi sebagai selesai',
                ];
            }

            // Check if materi exists
            $materi = $this->materiRepository->find($materiId);
            if (!$materi) {
                return [
                    'success' => false,
                    'message' => 'Materi tidak ditemukan',
                ];
            }

            // Get active enrollment
            $activeEnrollment = $this->userKelasRepository->getActiveEnrollment($userId);
            if (!$activeEnrollment) {
                return [
                    'success' => false,
                    'message' => 'Anda belum enroll ke kelas manapun',
                ];
            }

            // Check if materi belongs to the active kelas
            if (!$this->materiRepository->belongsToKelas($materiId, $activeEnrollment->kelas_id)) {
                return [
                    'success' => false,
                    'message' => 'Materi tidak termasuk dalam kelas yang sedang Anda ikuti',
                ];
            }

            DB::beginTransaction();
            
            // Create or update progress
            $progresId = $this->progresBelajarRepository->createOrUpdate(
                $userId,
                $materiId,
                $activeEnrollment->kelas_id,
                true
            );

            // Update enrollment status to in_progress if still enrolled
            if ($activeEnrollment->status === 'enrolled') {
                $this->userKelasRepository->updateStatus($activeEnrollment->id, 'in_progress');
            }

            // Check if kelas is completed
            $this->checkKelasCompletion($userId, $activeEnrollment->kelas_id);

            DB::commit();

            Log::info('Materi marked as completed', [
                'user_id' => $userId,
                'materi_id' => $materiId,
                'progres_id' => $progresId,
            ]);

            // Get progress data using Repository
            $progresList = $this->progresBelajarRepository->getWithRelations([
                'id' => $progresId,
            ], 0); // 0 = get all, not paginated
            
            $progres = is_iterable($progresList) ? collect($progresList)->first() : $progresList;

            return [
                'success' => true,
                'message' => 'Materi berhasil ditandai sebagai selesai',
                'data' => $progres,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to mark materi as completed', [
                'user_id' => $userId,
                'materi_id' => $materiId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal menyimpan progres: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Mark materi as incomplete
     */
    public function markIncomplete(int $userId, int $materiId): array
    {
        try {
            $user = $this->userRepository->find($userId);

            if (!$user || $user->role !== 'peserta') {
                return [
                    'success' => false,
                    'message' => 'Hanya peserta yang dapat mengubah status progres',
                ];
            }

            // Find progress using Repository
            $progres = $this->progresBelajarRepository->getByUserAndMateri($userId, $materiId);

            if (!$progres) {
                return [
                    'success' => false,
                    'message' => 'Progres tidak ditemukan',
                ];
            }

            // Update progress using Repository
            $this->progresBelajarRepository->createOrUpdate(
                $userId,
                $materiId,
                $progres->kelas_id ?? 0,
                false
            );

            Log::info('Materi marked as incomplete', [
                'user_id' => $userId,
                'materi_id' => $materiId,
            ]);

            // Get updated progress using Repository
            $updatedProgress = $this->progresBelajarRepository->getByUserAndMateri($userId, $materiId);

            return [
                'success' => true,
                'message' => 'Status progres telah diubah',
                'data' => $updatedProgress,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to mark materi as incomplete', [
                'user_id' => $userId,
                'materi_id' => $materiId,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal mengubah status progres: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Get user's progress
     */
    public function getMyProgress(int $userId): array
    {
        try {
            $activeEnrollment = $this->userKelasRepository->getActiveEnrollment($userId);

            if (!$activeEnrollment) {
                return [
                    'success' => true,
                    'data' => [
                        'enrollment' => null,
                        'progress' => [],
                    ],
                ];
            }

            $progress = $this->progresBelajarRepository->getByUserId($userId, $activeEnrollment->kelas_id);

            return [
                'success' => true,
                'data' => [
                    'enrollment' => [
                        'id' => $activeEnrollment->id,
                        'kelas_id' => $activeEnrollment->kelas_id,
                        'status' => $activeEnrollment->status,
                        'enrolled_at' => $activeEnrollment->enrolled_at,
                        'kelas' => [
                            'id' => $activeEnrollment->kelas_id,
                            'name' => $activeEnrollment->kelas_name,
                            'slug' => $activeEnrollment->kelas_slug,
                            'description' => $activeEnrollment->kelas_description,
                        ],
                    ],
                    'progress' => $progress,
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch user progress', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'data' => [
                    'enrollment' => null,
                    'progress' => [],
                ],
            ];
        }
    }

    /**
     * Check if kelas is completed and generate certificate
     */
    private function checkKelasCompletion(int $userId, int $kelasId): void
    {
        try {
            // Get total materi in kelas
            $totalMateri = $this->kelasRepository->getMaterisCount($kelasId);

            if ($totalMateri === 0) {
                return;
            }

            // Get completed materi count
            $completedMateri = $this->progresBelajarRepository->getCompletedCount($userId, $kelasId);

            // Check enrollment status
            $enrollment = $this->userKelasRepository->getByUserAndKelas($userId, $kelasId);

            // If all materi completed and enrollment not completed
            if ($completedMateri >= $totalMateri && $enrollment && $enrollment->status !== 'completed') {
                // Mark enrollment as completed
                $this->userKelasRepository->markAsCompleted($enrollment->id);

                // Generate certificate if not exists
                if (!$this->certificateRepository->existsByUserAndKelas($userId, $kelasId)) {
                    $certificateNumber = $this->certificateRepository->generateCertificateNumber();
                    $this->certificateRepository->createCertificate($userId, $kelasId, $certificateNumber);
                    
                    Log::info('Certificate generated', [
                        'user_id' => $userId,
                        'kelas_id' => $kelasId,
                        'certificate_number' => $certificateNumber,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Failed to check kelas completion', [
                'user_id' => $userId,
                'kelas_id' => $kelasId,
                'error' => $e->getMessage(),
            ]);
        }
    }
}
