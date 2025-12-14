<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\LogoutService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LogoutController extends Controller
{
    protected $logoutService;

    public function __construct(LogoutService $logoutService)
    {
        $this->logoutService = $logoutService;
    }

    /**
     * Maneja la petición de logout vía API
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function __invoke(Request $request): JsonResponse
    {
        $result = $this->logoutService->handle($request);

        if ($result['status'] === 'success') {
            return response()->json([
                'message' => $result['message']
            ], 200)->withHeaders($result['headers']);
        }

        return response()->json([
            'message' => $result['message'],
            'error' => $result['error'] ?? 'Error desconocido'
        ], 500);
    }
}