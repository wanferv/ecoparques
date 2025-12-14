<?php // app/Models/AforoEspecificoDiaHorario.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AforoEspecificoDiaHorario extends Model
{
    protected $table='eco_aforo_especifico_dia_horario';
    public $timestamps=false;
    protected $fillable=['id_ecoparque','id_horario','fecha','aforo'];
}
