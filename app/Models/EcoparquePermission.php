<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoparquePermission extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'ecoparque_permissions';

    // Campos que pueden ser asignados masivamente
    protected $fillable = ['name', 'description'];

    // Si tu clave primaria no es 'id', defínela aquí
    // protected $primaryKey = 'id';
}