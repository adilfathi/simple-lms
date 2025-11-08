<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CertificateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    protected $certificateService;

    public function __construct(CertificateService $certificateService)
    {
        $this->certificateService = $certificateService;
    }

    /**
     * Get user's certificates
     */
    public function myCertificates(): JsonResponse
    {
        $result = $this->certificateService->getMyCertificates(Auth::id());

        return response()->json($result);
    }

    /**
     * Get single certificate
     */
    public function show($id): JsonResponse
    {
        $result = $this->certificateService->getCertificate($id, Auth::id());

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }

    /**
     * Get certificate by kelas
     */
    public function getByKelas($kelasId): JsonResponse
    {
        $result = $this->certificateService->getCertificateByKelas(Auth::id(), $kelasId);

        if (!$result['success']) {
            return response()->json($result, 404);
        }

        return response()->json($result);
    }
}
