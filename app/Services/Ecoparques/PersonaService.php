<?php

namespace App\Services\Ecoparques;

use App\Models\EcoPersona;
use Illuminate\Support\Facades\Log;

class PersonaService
{
    /**
     * Busca una persona por tipo y número de identificación.
     * * @param int $tipoIdentificacionId
     * @param string $numeroIdentificacion
     * @return EcoPersona|null
     */
    public function buscarPersona(int $tipoIdentificacionId, string $numeroIdentificacion): ?EcoPersona
    {
      //  Log::info("Buscando persona con ID tipo: {$tipoIdentificacionId} y número: {$numeroIdentificacion}");
        
        $persona = EcoPersona::where('tipo_identificacion_id', $tipoIdentificacionId)
                             ->where('numero_identificacion', $numeroIdentificacion)
                             ->first();

        return $persona;
    }

  /**
   * Registra una nueva persona (método original, sin validación).
   * @param array $data
   * @return EcoPersona
   */
  public function store(array $data): EcoPersona
  {
    $persona = EcoPersona::create($data);
    return $persona;
  }

  /**
   * Registra una sola persona con validación.
   * @param array $data
   * @return array|EcoPersona
   */
  public function storeSingle(array $data)
  {
    $validator = \Validator::make($data, [
      'nombre'                 => 'required|string|max:191',
      'tipo_identificacion_id' => 'required|integer|exists:eco_tipos_identificacion,id',
      'numero_identificacion'  => 'required|string|max:191|unique:eco_personas,numero_identificacion',
      'email'                  => 'nullable|string|email|max:191|unique:eco_personas,email',
      'numero_contacto'        => 'required|string|max:191',
    ]);
    if ($validator->fails()) {
      return ['errors' => $validator->errors()];
    }
    return $this->store($data);
  }

  /**
   * Registra varias personas con validación y manejo de errores.
   * @param array $personas
   * @return array
   */
  public function storeBatch(array $personas): array
  {
    $errores = [];
    $registradas = [];
    foreach ($personas as $idx => $personaData) {
      $validator = \Validator::make($personaData, [
        'nombre'                 => 'required|string|max:191',
        'tipo_identificacion_id' => 'required|integer|exists:eco_tipos_identificacion,id',
        'numero_identificacion'  => 'required|string|max:191|unique:eco_personas,numero_identificacion',
        'email'                  => 'nullable|string|email|max:191|unique:eco_personas,email',
        'numero_contacto'        => 'required|string|max:191',
      ]);
      if ($validator->fails()) {
        $errores[$idx] = $validator->errors();
        continue;
      }
      try {
        $registradas[] = $this->store($personaData);
      } catch (\Exception $e) {
        \Log::error('Error al registrar persona en batch idx '.$idx.': ' . $e->getMessage());
        $errores[$idx] = $e->getMessage();
      }
    }
    return [
      'registradas' => $registradas,
      'errores' => $errores
    ];
  }
}