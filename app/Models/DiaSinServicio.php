<?php // app/Models/DiaSinServicio.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DiaSinServicio extends Model
{
    protected $table='eco_dias_sin_servicio';
    protected $fillable=['id_ecoparque','fecha','id_horario'];
}
