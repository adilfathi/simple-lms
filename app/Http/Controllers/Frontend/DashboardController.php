<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    protected $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Display the dashboard.
     */
    public function index(Request $request): Response
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            $result = $this->dashboardService->getAdminDashboard();
            $data = $result['success'] ? $result : ['stats' => $result['stats'] ?? []];
        } else {
            $result = $this->dashboardService->getPesertaDashboard($user->id);
            $data = $result['success'] ? $result : [
                'stats' => $result['stats'] ?? [],
                'recent_progress' => $result['recent_progress'] ?? [],
                'materi_belum_dikerjakan' => $result['materi_belum_dikerjakan'] ?? [],
            ];
        }

        return Inertia::render('Dashboard', $data);
    }
}

