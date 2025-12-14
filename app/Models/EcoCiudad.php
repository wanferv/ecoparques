<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoCiudad extends Model
{
    use HasFactory;
    
    protected $table = 'eco_ciudades';
    
    protected $fillable = [
        'nombre_ciudad',
        'id_pais'
    ];

    /**
     * Define la relación con el modelo EcoPais.
     */
    public function pais()
    {
        return $this->belongsTo(EcoPais::class, 'id_pais');
    }
}