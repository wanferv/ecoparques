<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoAforoEspecifico extends Model
{
    use HasFactory;

    protected $table = 'eco_aforo_especifico_dia_horario';

    protected $fillable = [
        'id_ecoparque',
        'fecha',
        'id_horario',
        'aforo'
    ];
}