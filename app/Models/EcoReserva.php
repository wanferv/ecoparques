<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoReserva extends Model
{
    use HasFactory;

    protected $table = 'eco_reservas';

    protected $fillable = [
        'id_ecoparque',
        'id_persona',
        'fecha',
        'ip_adress',
        'codigo_unico_reserva',
        'id_estado_reserva',
        'id_horario',
        'cupos',
        'hora_ingreso',
        'hora_salida',
        'codigo_grupo_reserva',
    ];

   public function ecoparque()
    {
        return $this->belongsTo(Ecoparque::class, 'id_ecoparque');
    }

    /**
     * ✅ Relación con el modelo EcoHorario
     */
    public function horario()
    {
        return $this->belongsTo(EcoHorario::class, 'id_horario');
    }


    public function persona()
    {
        return $this->belongsTo(EcoPersona::class, 'id_persona');
    }

    public function estadoReserva()
    {
        return $this->belongsTo(EcoEstadoReserva::class, 'id_estado_reserva','id');
    }
}