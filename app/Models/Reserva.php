<?php // app/Models/Reserva.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $table='eco_reservas';
    protected $fillable=['id_ecoparque','id_persona','fecha','ip_adress','codigo_unico_reserva',
        'id_estado_reserva','id_horario','cupos'];
    public function ecoparque(){ return $this->belongsTo(Ecoparque::class,'id_ecoparque'); }
    public function horario(){ return $this->belongsTo(HorarioIngreso::class,'id_horario'); }

    

    
}
