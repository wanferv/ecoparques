<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email'],
            'password' => ['required'],
        ]);

        $email = $request->email;
        $password = $request->password;
        $user = User::where('email', $email)->first();

        // Si existe y está bloqueado
        if ($user && $user->bloqueado) {
            return response()->json([
                'message' => 'Usuario bloqueado por intentos fallidos. Contacte al administrador.'
            ], 403);
        }

        // ¿Es usuario institucional?
        if (Str::endsWith($email, '@cali.gov.co')) {
            $password_base64 = base64_encode($password);
            $ldapUrl = "https://web1.cali.gov.co/aplicaciones/leo/apildap.php?email=$email&password=$password_base64";

            try {
                $ldapResponse = Http::timeout(5)->get($ldapUrl);
                $ldapData = $ldapResponse->json();
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'No se pudo conectar al servicio de autenticación institucional.'
                ], 503);
            }

            if (!empty($ldapData['return']) && $ldapData['return'] === true) {
                if (!$user) {
                    $user = User::create([
                        'name' => $ldapData['name'] ?? 'Usuario institucional',
                        'email' => $email,
                        'employee_id' => $ldapData['employeeID'] ?? null,
                        'employee_type' => $ldapData['employeeType'] ?? null,
                        'organization' => $ldapData['organization'] ?? null,
                        'federado_ldap' => true,
                        'bloqueado' => false,
                        'intentos_fallidos' => 0,
                        'password' => bcrypt(Str::random(16)),
                        'estado' => 'activo',
                    ]);
                    $user->assignRole('usuario_institucional');
                }
                // Reinicia intentos fallidos si tenía
                $user->intentos_fallidos = 0;
                $user->bloqueado = false;
                $user->last_login = now();  // Actualiza última conexión
                $user->save();

                // Genera token API (Sanctum)
                $token = $user->createToken('API Token')->plainTextToken;

                return response()->json([
                    'message' => 'Login exitoso',
                    'user' => $user,
                    'token' => $token,
                    'roles' => $user->getRoleNames(),
                    'permisos' => $user->getAllPermissions()->pluck('name'),
                ]);
            } else {
                // Falló LDAP → intenta local
                if ($user && Hash::check($password, $user->password)) {
                    $user->intentos_fallidos = 0;
                    $user->bloqueado = false;
                    $user->last_login = now(); 
                    $user->save();

                    $token = $user->createToken('API Token')->plainTextToken;

                    return response()->json([
                        'message' => 'Login exitoso',
                        'user' => $user,
                        'token' => $token,
                        'roles' => $user->getRoleNames(),
                       // 'permisos' => $user->getAllPermissions()->pluck('name'),
                        'permisos' => $user->getPermissionNames(),
                    ]);
                } else {
                    if ($user) {
                        $user->intentos_fallidos += 1;
                        if ($user->intentos_fallidos >= 3) {
                            $user->bloqueado = true;
                        }
                        $user->save();
                    }
                    $restantes = $user ? (3 - $user->intentos_fallidos) : 2;
                    $msg = ($user && $user->intentos_fallidos < 3)
                        ? "Usuario o contraseña incorrectos. Le queda(n) $restantes intento(s) antes del bloqueo."
                        : "Usuario o contraseña incorrectos.";
                    return response()->json(['message' => $msg], 401);
                }
            }
        } else {
            // Usuario externo (solo local)
            if ($user && Hash::check($password, $user->password)) {
                $user->intentos_fallidos = 0;
                $user->bloqueado = false;
                $user->save();

                $token = $user->createToken('API Token')->plainTextToken;

                return response()->json([
                    'message' => 'Login exitoso',
                    'user' => $user,
                    'token' => $token,
                    'roles' => $user->getRoleNames(),
                    //'permisos' => $user->getAllPermissions()->pluck('name'),
                    'permisos' => $user->getPermissionNames(),
                ]);
            } else {
                if ($user) {
                    $user->intentos_fallidos += 1;
                    if ($user->intentos_fallidos >= 3) {
                        $user->bloqueado = true;
                    }
                    $user->save();
                }
                $restantes = $user ? (3 - $user->intentos_fallidos) : 2;
                $msg = ($user && $user->intentos_fallidos < 3)
                    ? "Usuario o contraseña incorrectos. Le queda(n) $restantes intento(s) antes del bloqueo."
                    : "Usuario o contraseña incorrectos.";
                return response()->json(['message' => $msg], 401);
            }
        }
    }



/*     public function logout(Request $request)
    {
        Log::info("Logout5 iniciado para usuario ID: " . $request->user()->id); // Corregí el uso del helper
        
        $user = $request->user();
        if ($user) {
            $user->tokens()->delete(); // Revoca todos los tokens
            return response()->json(['message' => 'Logout exitoso']);
        }
        return response()->json(['message' => 'No autenticado'], 401);
    } */

         public function logout(Request $request)
    {
        // Verifica si hay un usuario autenticado
        if (Auth::guard('sanctum')->user()) {
            // Revoca el token de autenticación del usuario actual
            $request->user()->currentAccessToken()->delete();
            return response()->json(['message' => 'Cierre de sesión exitoso.'], 200);
        }

        // Si no hay un usuario autenticado, devuelve un error
        return response()->json(['message' => 'No se pudo cerrar la sesión. No hay usuario autenticado.'], 401);
    }
    
}
