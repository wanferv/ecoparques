<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoAforoEspecificoDia extends Model
{
    use HasFactory;

    protected $table = 'eco_aforo_especifico_dia';

    protected $fillable = [
        'id_ecoparque',
        'fecha',
        'aforo',
    ];

    /**
     * Define la relación con el Ecoparque.
     */
    public function ecoparque()
    {
        return $this->belongsTo(Ecoparque::class, 'id_ecoparque');
    }
}