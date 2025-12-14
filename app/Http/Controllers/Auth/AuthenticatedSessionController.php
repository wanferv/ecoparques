<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request)
    {
    $request->validate([
        'email' => ['required', 'string', 'email'],
        'password' => ['required', 'string'],
    ]);

    $email = $request->email;
    $password = $request->password;

    $user = \App\Models\User::where('email', $email)->first();

    // Si existe y está bloqueado
    if ($user && $user->bloqueado) {
        return back()->withErrors(['email' => 'Usuario bloqueado por intentos fallidos. Contacte al administrador.']);
    }

    if (\Illuminate\Support\Str::endsWith($email, '@cali.gov.co')) {
        // ---- INICIO FLUJO LDAP ----
        $password_base64 = base64_encode($password);
        $ldapUrl = "https://web1.cali.gov.co/aplicaciones/leo/apildap.php?email=$email&password=$password_base64";

        try {
            $ldapResponse = \Illuminate\Support\Facades\Http::timeout(5)->get($ldapUrl);
            $ldapData = $ldapResponse->json();
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'No se pudo conectar al servicio de autenticación institucional.']);
        }

        if (!empty($ldapData['return']) && $ldapData['return'] === true) {
            // LDAP OK: crear usuario local si no existe
            if (!$user) {
                Log::info('LDAP data:', $ldapData);
                $user = \App\Models\User::create([
                    'name' => $ldapData['name'] ?? 'Usuario institucional',
                    'email' => $email,
                    'employee_id' => $ldapData['employeeID'] ?? null,
                    'employee_type' => $ldapData['employeeType'] ?? null,
                    'organization' => $ldapData['organization'] ?? null,
                    'federado_ldap' => true,
                    'bloqueado' => false,
                    'intentos_fallidos' => 0,
                    'password' => bcrypt(\Illuminate\Support\Str::random(16)),
                    'estado' => 'activo',
                ]);
                $user->assignRole('usuario_institucional');
            }
            // Reset intentos
            $user->intentos_fallidos = 0;
            $user->bloqueado = false;
            $user->save();

            \Illuminate\Support\Facades\Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false));
        } else {
            // LDAP FALLÓ → validar local
            if ($user && \Illuminate\Support\Facades\Hash::check($password, $user->password)) {
                $user->intentos_fallidos = 0;
                $user->bloqueado = false;
                $user->save();

                \Illuminate\Support\Facades\Auth::login($user, $request->boolean('remember'));
                $request->session()->regenerate();

                return redirect()->intended(route('dashboard', absolute: false));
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
                return back()->withErrors(['email' => $msg]);
            }
        }
        // ---- FIN FLUJO LDAP ----
    } else {
        // Usuario externo (solo local)
        if ($user && \Illuminate\Support\Facades\Hash::check($password, $user->password)) {
            $user->intentos_fallidos = 0;
            $user->bloqueado = false;
            $user->save();

            \Illuminate\Support\Facades\Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard', absolute: false));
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
            return back()->withErrors(['email' => $msg]);
        }
    }
    }


    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
