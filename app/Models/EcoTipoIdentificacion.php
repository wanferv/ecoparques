<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoTipoIdentificacion extends Model
{
    use HasFactory;
    
    // Asigna el nombre de la tabla si es diferente al plural del modelo
    protected $table = 'eco_tipos_identificacion';
    
    // Define la clave primaria si no se llama 'id'
    protected $primaryKey = 'id';

    /**
     * Los atributos que se pueden asignar masivamente.
     *
     * @var array
     */
    protected $fillable = [
        'nombre'
    ];
}