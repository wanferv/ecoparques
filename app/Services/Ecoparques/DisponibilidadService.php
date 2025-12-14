<?php

namespace App\Services\Ecoparques;


use App\Models\EcoHorario;
use App\Models\EcoReserva;
use App\Models\EcoAforoEspecifico;
use App\Models\EcoAforoEspecificoDia;
use App\Models\EcoEstadoReserva;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


use App\Models\EcoGenero; 
use App\Models\EcoPais; 
use App\Models\EcoOcupacion; 

use App\Models\EcoTipoIdentificacion;

class DisponibilidadService
{
  
     /**
     * Obtiene los horarios disponibles y el aforo para un ecoparque en una fecha.
     * @param int $ecoparqueId
     * @param string $fecha
     * @return array
     */
    public function getHorariosAforo(int $ecoparqueId, string $fecha): array
    {
        //  Corregido: 'horario' en lugar de 'nombre'
        $horarios = EcoHorario::select('id', 'horario', 'aforo')
                               ->where('id_ecoparque', $ecoparqueId)
                               ->where('activo', 1)
                               ->get();

            //  AFORO ESPECIFICO HORARIO
            $aforoDia = EcoAforoEspecificoDia::where('id_ecoparque', $ecoparqueId)
                                 ->where('fecha', $fecha)
                                 ->first(); 
                               
        $disponibilidad = [];
        foreach ($horarios as $horario) {
            //  Corregido: 'aforo' en lugar de 'aforo_total'
              $aforoBase = $horario->aforo;
            
          
        //Log::info('Datos del aforoDia:', ['aforoDia' => $aforoDia]);  

            $aforoMaximo = $aforoDia ? $aforoDia->aforo : $aforoBase;
      
          //  Log::info('Datos del aforoMaximo:', ['aforoMaximo:' => $aforoMaximo]);  


            //  AFORO ESPECIFICO HORARIO
            $aforoEspecifico = EcoAforoEspecifico::where('id_ecoparque', $ecoparqueId)
                                                  ->where('fecha', $fecha)
                                                  ->where('id_horario', $horario->id)
                                                  ->first();

                 

            
            $aforoMaximo = $aforoEspecifico ? $aforoEspecifico->aforo : $aforoMaximo;

            $reservasExistentes = EcoReserva::where('id_ecoparque', $ecoparqueId)
                                            ->where('fecha', $fecha)
                                            ->where('id_horario', $horario->id)
                                            ->sum('cupos');

            $cuposDisponibles = max(0, $aforoMaximo - $reservasExistentes);

            $disponibilidad[] = [
                'horario_id'         => $horario->id,
                'horario'            => $horario->horario,
                'aforo_total'        => (int) $aforoMaximo,
                'reservas_totales'   => (int) $reservasExistentes,
                'cupos_disponibles'  => (int) $cuposDisponibles,
            ];
        }

          $tiposIdentificacion = EcoTipoIdentificacion::select('id', 'nombre')->get();

        $tiposIdentificacion = EcoTipoIdentificacion::select('id', 'nombre')->get();
        $generos = EcoGenero::select('id', 'nombre')->get();
        $paises = EcoPais::select('id', 'nombre')->get();
        $ocupaciones = EcoOcupacion::select('id', 'nombre')->get();
        $estadosReserva = EcoEstadoReserva::select('id', 'nombre')->get();
        //$estadosReserva = DB::table('eco_estado_reserva')->select('id', 'nombre')->get();



        // ✅ Nuevo: Retornamos ambos conjuntos de datos
        return [
            'disponibilidad'       => $disponibilidad,
            'tipos_identificacion' => $tiposIdentificacion,
            'generos'              => $generos,
            'paises'               => $paises,
            'ocupaciones'          => $ocupaciones,
            'estados_reserva'      => $estadosReserva,
        ];
    }




}