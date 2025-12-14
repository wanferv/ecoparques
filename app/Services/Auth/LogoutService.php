<?php

namespace App\Services\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LogoutService
{
    /**
     * Maneja el proceso de cierre de sesión
     *
     * @param Request $request
     * @return array
     */
    public function handle(Request $request): array
    {
        try {
            $userId = Auth::id();
            
            // Registrar intento de logout
            Log::channel('federation')->info('Iniciando proceso de logout', [
                'user_id' => $userId
            ]);

            // Revocar tokens de Sanctum si existen
            if ($request->user() && method_exists($request->user(), 'tokens')) {
                // Eliminar todos los tokens del usuario
                $request->user()->tokens()->delete();
            }

            // Realizar logout
            Auth::logout();

            // Invalidar la sesión y regenerar token si existe sesión web
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            // Headers anti-caché
            $headers = [
                'Cache-Control' => 'no-store, no-cache, must-revalidate, post-check=0, pre-check=0',
                'Pragma' => 'no-cache',
                'Expires' => 'Sat, 01 Jan 2000 00:00:00 GMT'
            ];

            return [
                'status' => 'success',
                'message' => 'Has cerrado sesión correctamente',
                'headers' => $headers
            ];

        } catch (\Exception $e) {
            Log::channel('federation')->error('Error en proceso de logout', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => 'error',
                'message' => 'Error al cerrar sesión',
                'error' => $e->getMessage()
            ];
        }
    }
}