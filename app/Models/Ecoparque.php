<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ecoparque extends Model
{
    protected $table = 'eco_ecoparques';
    protected $fillable = [
        'name','slug','descripcion','direccion','telefono','email_contacto',
        'habilita_pagos','imagen_portada','imagen_recomendacion','cupo_diario',
        'reserva_x_usuario','latitude','longitude','activo'
    ];

    public function horarios(){ return $this->hasMany(HorarioIngreso::class,'id_ecoparque'); }
   
    public function reservas(){ return $this->hasMany(EcoReserva::class,'id_ecoparque'); }



    public function aforosDia(){ return $this->hasMany(AforoEspecificoDia::class,'id_ecoparque'); }
    public function aforosDiaHorario(){ return $this->hasMany(AforoEspecificoDiaHorario::class,'id_ecoparque'); }
    public function diasSinServicio(){ return $this->hasMany(DiaSinServicio::class,'id_ecoparque'); }
}
