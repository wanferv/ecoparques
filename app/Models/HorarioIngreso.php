<?php // app/Models/HorarioIngreso.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HorarioIngreso extends Model
{
    protected $table='eco_horarios_ingreso';
    protected $fillable=['id_ecoparque','horario','activo','aforo'];
    public function ecoparque(){ return $this->belongsTo(Ecoparque::class,'id_ecoparque'); }
    public function reservas(){ return $this->hasMany(EcoReserva::class,'id_horario'); }
}
