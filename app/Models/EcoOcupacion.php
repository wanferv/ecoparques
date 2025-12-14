<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcoOcupacion extends Model
{
    use HasFactory;
    
    protected $table = 'eco_ocupaciones';

    protected $fillable = [
        'nombre'
    ];
}