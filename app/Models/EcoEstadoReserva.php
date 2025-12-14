<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoEstadoReserva extends Model
{
    use HasFactory;

    protected $table = 'eco_estado_reserva'; // Asegúrate de que este es el nombre de tu tabla
    protected $fillable = ['nombre'];

    // Si tu tabla no usa las columnas 'created_at' y 'updated_at'
    public $timestamps = false;
}