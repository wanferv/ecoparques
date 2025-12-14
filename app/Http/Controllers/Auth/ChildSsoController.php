<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ChildSsoController extends Controller
{
    /**
     * Redirige al navegador del usuario a la aplicación padre para el inicio de sesión SSO.
     * Esta es la única función de este controlador.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function redirectToParent(Request $request)
    {
        // 1. Obtiene la URL de callback de la app hija
        // Esta es la URL que la app padre usará para devolver el token JWT
        $callbackUrl = route('sso.callback');

        // 2. Obtiene la URL base de la app padre desde el archivo .env
        $parentUrl = rtrim(config('services.parent_sso.url'), '/');

        // 3. Construye la URL de redirección completa para el navegador
        // Se adjunta la URL de callback como un parámetro de consulta
        $redirectUrl = $parentUrl . '?return_url=' . urlencode($callbackUrl);

        Log::channel('federation')->info('Redirigiendo a la app padre para SSO', [
            'callback' => $callbackUrl,
            'target'   => $redirectUrl,
        ]);

        return redirect()->away($redirectUrl);
    }
}