<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoHorario extends Model
{
    use HasFactory;

    protected $table = 'eco_horarios_ingreso';

    protected $fillable = [
        'id_ecoparque',
        'horario',
        'activo',
        'aforo'
       
    ];
}