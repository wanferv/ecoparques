<?php

return [
    // Endpoint base (sin slash al final)
    'base_url' => env('TUCOMPRA_BASE_URL', 'https://ws.tucompra.net/tcWSDRest/api'),
    'usuario' => env('TUCOMPRA_USUARIO', ''),
    'clave' => env('TUCOMPRA_CLAVE', ''),
    'terminal' => env('TUCOMPRA_TERMINAL', ''),
    // modo sandbox
    'sandbox' => env('TUCOMPRA_SANDBOX', true),
];
