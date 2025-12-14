<?php

namespace App\Http\Controllers\Auth;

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
     * Maneja el logout para peticiones web tradicionales
     */
    public function logout(Request $request)
    {
        $result = $this->logoutService->handle($request);

        if ($result['status'] === 'success') {
            return redirect('/login')
                ->with('logout_success', $result['message'])
                ->withHeaders($result['headers']);
        }

        return redirect()
            ->back()
            ->with('error', $result['message']);
    }

    /**
     * Maneja el logout para peticiones API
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
