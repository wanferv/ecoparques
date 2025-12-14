<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;

class AuthRedirectController extends Controller
{
    public function show()
    {
       /*  // Construye URL de autorización del PADRE con callback a la HIJA
        $callback = urlencode(route('sso.callback'));
        $authorize = config('app.url').'/apilogin'; // fallback propio

        $issuer = config('services.sso.authorize_url') 
               ?? env('SSO_AUTHORIZE_URL');

        // ej: el PADRE redirige a /sso/callback?jwt_token=...
        $loginUrl = $issuer.'?redirect_uri='.$callback;

        return view('auth.apilogin', compact('loginUrl')); */
    }
}
