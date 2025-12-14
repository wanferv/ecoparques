<?php

namespace App\Services\Ecoparques;

// Importa los modelos que vas a utilizar

use App\Models\EcoGenero;
use App\Models\EcoOcupacion;
use App\Models\EcoPais;
use App\Models\EcoTipoIdentificacion;


class CatalogoService
{
    /**
     * Obtiene los horarios de un ecoparque por su ID.
     * @param int $ecoparque_id
     * @return \Illuminate\Support\Collection
     */
    public function obtenerHorariosPorEcoparque($ecoparque_id)
    {
        // Usar el modelo HorarioIngreso para obtener los horarios activos del ecoparque
        return \App\Models\HorarioIngreso::where('id_ecoparque', $ecoparque_id)
            ->where('activo', 1)
            ->orderBy('horario')
            ->get();
    }
    /**
     * Obtiene todos los catálogos principales.
     *
     * @return array
     */
    public function obtenerCatalogosPrincipales()
    {
        // Usa los modelos de Eloquent para obtener los datos
        $tiposIdentificacion = EcoTipoIdentificacion::orderBy('nombre')->get();
        $generos = EcoGenero::orderBy('nombre')->get();
        $ocupaciones = EcoOcupacion::orderBy('nombre')->get();
        $paises = EcoPais::orderBy('nombre')->get();

        // Devuelve un array con todos los catálogos
        return [
            'tipos_identificacion' => $tiposIdentificacion,
            'generos' => $generos,
            'ocupaciones' => $ocupaciones,
            'paises' => $paises,
        ];
    }
}