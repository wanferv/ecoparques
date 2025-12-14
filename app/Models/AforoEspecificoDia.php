<?php // app/Models/AforoEspecificoDia.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AforoEspecificoDia extends Model
{
    protected $table='eco_aforo_especifico_dia';
    public $timestamps=false;
    protected $fillable=['id_ecoparque','fecha','aforo'];
}
