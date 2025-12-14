<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EcoPersona extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'eco_personas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nombre',
        'tipo_identificacion_id',
        'numero_identificacion',
        'fecha_nacimiento',
        'genero_id',
        'pais_residencia_id',
        'id_ciudad_reside',
        'id_comuna',
        'id_barrio',
        'numero_contacto',
        'email',
        'ocupacion_id',
    ];


       public function reservas()
    {
        return $this->hasMany(EcoReserva::class, 'id_persona');
    }

      /**
     * Relación con el género.
     * @return BelongsTo
     */
    public function genero(): BelongsTo
    {
        return $this->belongsTo(EcoGenero::class);
    }

    /**
     * Relación con el tipo de identificación.
     * @return BelongsTo
     */
    public function tipoIdentificacion(): BelongsTo
    {
        return $this->belongsTo(EcoTipoIdentificacion::class);
    }
    
    /**
     * Relación con el país de residencia.
     * @return BelongsTo
     */
    public function paisResidencia(): BelongsTo
    {
        return $this->belongsTo(EcoPais::class, 'pais_residencia_id');
    }

    /**
     * Relación con la ciudad de residencia.
     * @return BelongsTo
     */
    public function ciudadResidencia(): BelongsTo
    {
        return $this->belongsTo(EcoCiudad::class, 'id_ciudad_reside', 'id_ciudad');
    }

    /**
     * Relación con la ocupación.
     * @return BelongsTo
     */
    public function ocupacion(): BelongsTo
    {
        return $this->belongsTo(EcoOcupacion::class, 'ocupacion_id', 'id');
    }

 /*    // Opcional: Relaciones si la persona tiene un barrio y una comuna
    public function comuna(): BelongsTo
    {
        return $this->belongsTo(EcoComuna::class, 'id_comuna');
    }

    public function barrio(): BelongsTo
    {
        return $this->belongsTo(EcoBarrio::class, 'id_barrio');
    } */
}