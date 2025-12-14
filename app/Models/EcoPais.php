<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


use Illuminate\Database\Eloquent\Relations\HasMany;

class EcoPais extends Model
{
    use HasFactory;
    
    protected $table = 'eco_paises';

    protected $fillable = [
        'nombre'
    ];


      public function ciudades(): HasMany
    {
        return $this->hasMany(EcoCiudad::class, 'id_pais');
    }
}