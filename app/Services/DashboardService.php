<?php

namespace App\Services;

use App\Repositories\MateriRepository;
use App\Repositories\ProgresBelajarRepository;
use App\Repositories\UserRepository;
use App\Repositories\UserKelasRepository;
use App\Repositories\KelasRepository;
use Illuminate\Support\Facades\Log;

class DashboardService
{
    protected $materiRepository;
    protected $progresBelajarRepository;
    protected $userRepository;
    protected $userKelasRepository;
    protected $kelasRepository;

    public function __construct(
        MateriRepository $materiRepository,
        ProgresBelajarRepository $progresBelajarRepository,
        UserRepository $userRepository,
        UserKelasRepository $userKelasRepository,
        KelasRepository $kelasRepository
    ) {
        $this->materiRepository = $materiRepository;
        $this->progresBelajarRepository = $progresBelajarRepository;
        $this->userRepository = $userRepository;
        $this->userKelasRepository = $userKelasRepository;
        $this->kelasRepository = $kelasRepository;
    }

    /**
     * Get admin dashboard data
     */
    public function getAdminDashboard(): array
    {
        try {
            Log::info('Fetching admin dashboard data');
            
            $totalMateri = $this->materiRepository->countTotal();
            $materiPublished = $this->materiRepository->countPublished();
            $totalPeserta = $this->userRepository->countByRole('peserta');

            return [
                'success' => true,
                'stats' => [
                    'total_materi' => $totalMateri,
                    'materi_published' => $materiPublished,
                    'total_peserta' => $totalPeserta,
                ],
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch admin dashboard data', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'stats' => [
                    'total_materi' => 0,
                    'materi_published' => 0,
                    'total_peserta' => 0,
                ],
            ];
        }
    }

    /**
     * Get peserta dashboard data
     */
    public function getPesertaDashboard(int $userId): array
    {
        try {
            Log::info('Fetching peserta dashboard data', ['user_id' => $userId]);
            
            // Get active enrollment
            $activeEnrollment = $this->userKelasRepository->getActiveEnrollment($userId);

            if (!$activeEnrollment) {
                Log::info('No active enrollment found for user', ['user_id' => $userId]);
                
                return [
                    'success' => true,
                    'stats' => [
                        'total_materi' => 0,
                        'materi_selesai' => 0,
                        'materi_belum_selesai' => 0,
                        'persentase_progress' => 0,
                    ],
                    'recent_progress' => [],
                    'materi_belum_dikerjakan' => [],
                ];
            }

            // Get total materi in active kelas
            $totalMateri = $this->kelasRepository->getMaterisCount($activeEnrollment->kelas_id);
            
            // Get progress
            $progress = $this->progresBelajarRepository->getByUserId($userId, $activeEnrollment->kelas_id);
            $completedCount = $progress->where('is_completed', true)->count();
            $persentaseProgress = $totalMateri > 0 ? round(($completedCount / $totalMateri) * 100, 1) : 0;

            // Get recent progress (latest 5 completed)
            $recentProgress = $progress
                ->where('is_completed', true)
                ->take(5)
                ->map(function ($prog) {
                    return [
                        'id' => $prog->id,
                        'materi' => [
                            'id' => $prog->materi_id,
                            'title' => $prog->materi_title,
                            'slug' => $prog->materi_slug,
                        ],
                        'updated_at' => $prog->updated_at,
                        'is_completed' => $prog->is_completed,
                    ];
                });

            // Get materi yang belum selesai dari kelas aktif (menggunakan Repository)
            $completedMateriIds = $progress
                ->where('is_completed', true)
                ->pluck('materi_id')
                ->toArray();

            $materiBelumDikerjakan = $this->materiRepository->getByKelasWithTags(
                $activeEnrollment->kelas_id,
                $completedMateriIds,
                5
            );

            Log::info('Peserta dashboard data fetched successfully', [
                'user_id' => $userId,
                'total_materi' => $totalMateri,
                'completed' => $completedCount,
            ]);

            return [
                'success' => true,
                'stats' => [
                    'total_materi' => $totalMateri,
                    'materi_selesai' => $completedCount,
                    'materi_belum_selesai' => $totalMateri - $completedCount,
                    'persentase_progress' => $persentaseProgress,
                ],
                'recent_progress' => $recentProgress,
                'materi_belum_dikerjakan' => $materiBelumDikerjakan,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to fetch peserta dashboard data', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'stats' => [
                    'total_materi' => 0,
                    'materi_selesai' => 0,
                    'materi_belum_selesai' => 0,
                    'persentase_progress' => 0,
                ],
                'recent_progress' => [],
                'materi_belum_dikerjakan' => [],
            ];
        }
    }
}

