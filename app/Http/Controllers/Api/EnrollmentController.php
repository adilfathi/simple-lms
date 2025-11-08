<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EnrollmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    protected $enrollmentService;

    public function __construct(EnrollmentService $enrollmentService)
    {
        $this->enrollmentService = $enrollmentService;
    }

    /**
     * Get available classes for enrollment
     */
    public function availableClasses(): JsonResponse
    {
        $result = $this->enrollmentService->getAvailableClasses(Auth::id());

        if (!$result['success']) {
            return response()->json($result, 403);
        }

        return response()->json($result);
    }

    /**
     * Enroll to a class
     */
    public function enroll(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        $result = $this->enrollmentService->enroll(Auth::id(), $validated['kelas_id']);

        $statusCode = $result['success'] ? ($result['data'] ? 201 : 200) : ($result['message'] === 'Hanya peserta yang dapat enroll ke kelas' ? 403 : 400);

        return response()->json($result, $statusCode);
    }

    /**
     * Get user's enrollments
     */
    public function myEnrollments(): JsonResponse
    {
        $result = $this->enrollmentService->getUserEnrollments(Auth::id());

        return response()->json($result);
    }

    /**
     * Get active enrollment
     */
    public function activeEnrollment(): JsonResponse
    {
        $result = $this->enrollmentService->getActiveEnrollment(Auth::id());

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }
}
