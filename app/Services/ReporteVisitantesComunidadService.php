<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReporteVisitantesComunidadService
{
    public function getReporte(array $params = [])
    {

          DB::listen(function ($query) {
            Log::info("SQL ejecutado: " . $query->sql);
            Log::info("Bindings: " . json_encode($query->bindings));
        });

        

        // Filtros
        $ecoparqueId = $params['ecoparque_id'] ?? null;
        $fechaInicio = $params['fecha_inicio'] ?? null;
        $fechaFin = $params['fecha_fin'] ?? null;

        // Base de reservas filtrada
        $reservaModel = \App\Models\EcoReserva::query();
        if ($ecoparqueId) {
            $reservaModel->where('id_ecoparque', $ecoparqueId);
        }
        if ($fechaInicio) {
            $reservaModel->whereDate('fecha', '>=', $fechaInicio);
        }
        if ($fechaFin) {
            $reservaModel->whereDate('fecha', '<=', $fechaFin);
        }

        // Visitantes únicos: personas con al menos una reserva filtrada
        $visitantesUnicos = (clone $reservaModel)->distinct('id_persona')->count('id_persona');

        // Visitantes recurrentes: personas con más de una reserva filtrada
        $visitantesRecurrentes = (clone $reservaModel)
            ->select('id_persona', DB::raw('COUNT(*) as total'))
            ->groupBy('id_persona')
            ->having('total', '>', 1)
            ->count();

        // IDs de personas filtradas
        $personasIds = (clone $reservaModel)->distinct('id_persona')->pluck('id_persona')->toArray();

        // Distribución por género
        $generos = \App\Models\EcoGenero::pluck('nombre', 'id')->toArray();
        $generoCounts = \App\Models\EcoPersona::whereIn('id', $personasIds)
            ->selectRaw('genero_id, COUNT(*) as total')
            ->groupBy('genero_id')
            ->pluck('total', 'genero_id')->toArray();
        $distribucionGenero = [];
        foreach ($generos as $id => $nombre) {
            $distribucionGenero[$nombre] = $generoCounts[$id] ?? 0;
        }

        // Distribución por edad (rango) solo para personas con reservas filtradas
        $rangos = [
            '0-12' => [0, 12],
            '13-18' => [13, 18],
            '19-30' => [19, 30],
            '31-50' => [31, 50],
            '51+' => [51, 200],
        ];
        $hoy = now();
        $distribucionEdad = [];
        foreach ($rangos as $label => [$min, $max]) {
            $distribucionEdad[$label] = \App\Models\EcoPersona::whereIn('id', $personasIds)
                ->whereRaw('TIMESTAMPDIFF(YEAR, fecha_nacimiento, ?) BETWEEN ? AND ?', [$hoy, $min, $max])
                ->count();
        }

        // Distribución por ocupación solo para personas con reservas filtradas
        $ocupacionData = \App\Models\EcoPersona::whereIn('id', $personasIds)
            ->selectRaw('ocupacion_id, COUNT(*) as total')
            ->whereNotNull('ocupacion_id')
            ->groupBy('ocupacion_id')
            ->with('ocupacion')
            ->get()
            ->filter(function($row) { return $row->ocupacion; })
            ->mapWithKeys(function($row) {
                return [$row->ocupacion->nombre => $row->total];
            })->toArray();
        $distribucionOcupacion = $ocupacionData;

        // Procedencia solo para personas con reservas filtradas
        $procedencia = \App\Models\EcoPersona::whereIn('id', $personasIds)
            ->selectRaw('id_ciudad_reside, COUNT(*) as total')
            ->whereNotNull('id_ciudad_reside')
            ->groupBy('id_ciudad_reside')
            ->with('ciudadResidencia')
            ->get()
            ->filter(function($row) { return $row->ciudadResidencia; })
            ->mapWithKeys(function($row) {
                return [$row->ciudadResidencia->nombre_ciudad => $row->total];
            })->toArray();

        // No se calcula grupos especiales porque no existe el campo correspondiente

        return [
            'visitantes_unicos' => $visitantesUnicos,
            'visitantes_recurrentes' => $visitantesRecurrentes,
            'distribucion_genero' => $distribucionGenero,
            'distribucion_edad' => $distribucionEdad,
            'distribucion_ocupacion' => $distribucionOcupacion,
            'procedencia' => $procedencia,
        ];
    }
}
