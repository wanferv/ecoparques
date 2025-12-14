<?php

namespace App\Http\Middleware;

use App\Services\Auth\SsoFederationService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ConsumeSsoJwt
{
    protected $ssoService;

    public function __construct(SsoFederationService $ssoService)
    {
        $this->ssoService = $ssoService;
    }

    /**
     * Maneja una solicitud entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // DEBUG: Log de entrada al middleware
        Log::channel('federation')->info('ConsumeSsoJwt: Inicio de middleware', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'has_auth_check' => Auth::check()
        ]);

        // Si el usuario ya está autenticado, continuar
        if (Auth::check()) {
            Log::channel('federation')->info('ConsumeSsoJwt: Usuario ya autenticado, continuando.');
            return $next($request);
        }

        // Obtener el token JWT del query string o header
        $jwtToken = $request->query('jwt_token') ?: $request->bearerToken();

        // DEBUG: Log del token recibido
        Log::channel('federation')->info('ConsumeSsoJwt: Token recibido', [
            'token_present' => !empty($jwtToken),
            'token_preview' => substr($jwtToken ?? '', 0, 20) . '...'
        ]);

        // Procesar la autenticación mediante el servicio
        $result = $this->ssoService->processJwtAuthentication($jwtToken);

        // DEBUG: Log del resultado del servicio
        Log::channel('federation')->info('ConsumeSsoJwt: Resultado del servicio', ['result' => $result]);

        switch ($result['status']) {
            case 'success':
                // Regenerar sesión y guardar token
                $request->session()->regenerate();
                session(['sanctum_token_yal' => $result['token']]);

                // Limpiar token de la URL si existe
                if ($request->query('jwt_token')) {
                    return redirect()->to($request->fullUrlWithoutQuery('jwt_token'));
                }

                return redirect()->route('apps.token-bridge');

            case 'token_expired':
                return redirect()->route('login');

            case 'error':
                Log::channel('federation')->error('Error en federación SSO', [
                    'error' => $result['error'] ?? 'Error desconocido'
                ]);
                return redirect()->route('login');

            case 'no_token':
            default:
                return $next($request);
        }
    }
}
