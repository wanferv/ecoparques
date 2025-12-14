<?php

return [
    // Campos que se enmascaran en logs de cambios
    'masked_fields' => [
        'password', 'password_confirmation', 'token', 'authorization',
        'numero_tarjeta', 'cvv', 'documento',
    ],

    // Por cumplimiento: no almacenar payloads, solo hash y tamaño
    'store_request_body' => false,
    'max_body_length'    => 8192,
];
