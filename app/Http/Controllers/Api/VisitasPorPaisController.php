<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VisitasPorPaisController extends Controller
{
    public function index(Request $request)
    {
        $anio = $request->get('anio', Carbon::now()->year);

        // Obtener datos de visitas por país
        $visitasPorPais = DB::table('reservas')
            ->join('eco_pais', 'reservas.pais_id', '=', 'eco_pais.id')
            ->whereYear('reservas.fecha_reserva', $anio)
            ->where('reservas.estado_id', 2) // Asumiendo que 2 es el ID para reservas confirmadas/asistidas
            ->select(
                'eco_pais.nombre as pais',
                DB::raw('COUNT(*) as total_visitas')
            )
            ->groupBy('eco_pais.id', 'eco_pais.nombre')
            ->orderBy('total_visitas', 'desc')
            ->get();

        // Calcular el total para los porcentajes
        $totalVisitas = $visitasPorPais->sum('total_visitas');

        // Preparar datos para la gráfica y la tabla
        $labels = $visitasPorPais->pluck('pais')->toArray();
        $datos = $visitasPorPais->pluck('total_visitas')->toArray();

        // Agregar porcentajes a los datos de la tabla
        $tabla = $visitasPorPais->map(function($item) use ($totalVisitas) {
            return [
                'pais' => $item->pais,
                'total_visitas' => $item->total_visitas,
                'porcentaje' => $totalVisitas > 0 ? $item->total_visitas / $totalVisitas : 0
            ];
        });

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'data' => $datos
                ]
            ],
            'tabla' => $tabla
        ]);
    }
}