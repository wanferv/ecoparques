<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppSystem extends Model
{
    protected $table = 'apps';

    protected $fillable = [
        'nombre',
        'descripcion',
        'icono',
        'url_base',
        'tipo_protocolo',
        'entity_id',
        'client_id',
        'client_secret',
        'metadata_url',
        'claims_static',
        'orden_menu',
        'visible',
        'creado_por',
        'actualizado_por'
    ];

    protected $casts = [
        'claims_static' => 'array',
        'visible'       => 'boolean'
    ];
}
