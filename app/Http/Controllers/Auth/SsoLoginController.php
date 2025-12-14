<?php

namespace App\Http\Controllers;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class SsoLoginController extends Controller
{
    // Este método es llamado por el frontend para procesar el token JWT
    public function federate(Request $request)
    {
        Log::channel('federation')->info('SSO federate API hit', [
            'payload' => $request->all(),
        ]);

        $jwtToken = $request->input('jwt_token');

        if (!$jwtToken) {
            return response()->json(['message' => 'Token de federación no encontrado.'], 400);
        }

        try {
            $parentUser = JWTAuth::authenticate($jwtToken);

            if (!$parentUser) {
                return response()->json(['message' => 'Token inválido o usuario no encontrado.'], 401);
            }
            
            // Crea o actualiza el usuario localmente
            $user = User::updateOrCreate(
                ['email' => $parentUser->email],
                [
                    'name' => $parentUser->name ?? $parentUser->email,
                    'password' => Hash::make(Str::random(32)),
                    'identificacion' => $parentUser->identificacion ?? null,
                ]
            );

            Log::channel('federation')->info('User synced yalex', ['user_id' => $user->id, 'email' => $user->email]);

            // Genera el token de Sanctum para el frontend
            $sanctumToken = $user->createToken('auth-token')->plainTextToken;
            
            // Inicia la sesión de Laravel (necesaria para el middleware 'auth')
            Auth::login($user, true);
            $request->session()->regenerate();
            
            Log::channel('federation')->info('Session and Sanctum token created');

            return response()->json([
                'status' => 'success',
                'token'  => $sanctumToken,
                'user'   => $user->only(['id', 'name', 'email']),
            ]);

        } catch (\Throwable $e) {
            Log::channel('federation')->error('SSO API Error', [
                'msg'  => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return response()->json(['message' => 'Error de autenticación.'], 500);
        }
    }
}