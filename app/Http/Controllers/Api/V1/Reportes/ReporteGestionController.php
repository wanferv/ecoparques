<?php
namespace App\Http\Controllers\Api\V1\Reportes;

use App\Http\Controllers\Controller;
use App\Services\Reportes\ReporteGestionService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;


class ReporteGestionController extends Controller
{

    /**
     * API: Comparativo de ingresos (personas que asistieron)
     */
    public function comparativoIngresos(Request $request)
    {
        $data = $this->service->comparativoIngresos($request->desde, $request->hasta);
        return response()->json($data);
    }
    /**
     * Exportar comparativo de ecoparques a Excel
     */
    public function exportComparativoExcel(Request $request)
    {
        $anio = $request->input('anio') ?? date('Y');
        // Reservas realizadas
        $data_reservas = $this->service->comparativoEcoparques($anio.'-01-01', $anio.'-12-31');
        $tabla_reservas = $data_reservas['tabla'] ?? [];
        $labels_reservas = $data_reservas['labels'] ?? [];
        $ecoparques_reservas = $data_reservas['ecoparques'] ?? [];
        // Asistencias (ingresos)
        $data_ingresos = $this->service->comparativoIngresos($anio.'-01-01', $anio.'-12-31');
        $tabla_ingresos = $data_ingresos['tabla'] ?? [];
        $labels_ingresos = $data_ingresos['labels'] ?? [];
        $ecoparques_ingresos = $data_ingresos['ecoparques'] ?? [];
        // Visitas por país
    $data_paises = $this->service->visitasPorPais($anio);
    // $data_paises ahora tiene la forma: ['general'=>..., 'por_ecoparque'=>...]
    $tabla_paises = $data_paises['general']['tabla'] ?? ($data_paises['tabla'] ?? []);
    $labels_paises = $data_paises['general']['labels'] ?? ($data_paises['labels'] ?? []);
    // Asistencias por horario (rango anual)
    $data_asistencias_horario = $this->service->asistenciasPorEcoparqueYHorario($anio.'-01-01', $anio.'-12-31');

    // Pasar todas las tablas a la vista
        return Excel::download(new \App\Exports\ReporteExport([
            'reservas' => [
                'tabla' => $tabla_reservas,
                'labels' => $labels_reservas,
                'ecoparques' => $ecoparques_reservas
            ],
            'ingresos' => [
                'tabla' => $tabla_ingresos,
                'labels' => $labels_ingresos,
                'ecoparques' => $ecoparques_ingresos
            ],
            'paises' => $data_paises
            ,'asistencias_horario' => $data_asistencias_horario
        ], 'comparativo', null, $anio.'-01-01', $anio.'-12-31'), 'comparativo_ecoparques_'.$anio.'.xlsx');
    }

    /**
     * Exportar comparativo de ecoparques a PDF
     */
    public function exportComparativoPdf(Request $request)
    {
        $anio = $request->input('anio') ?? date('Y');
        // Reservas realizadas
        $data_reservas = $this->service->comparativoEcoparques($anio.'-01-01', $anio.'-12-31');
        $tabla_reservas = $data_reservas['tabla'] ?? [];
        $labels_reservas = $data_reservas['labels'] ?? [];
        $ecoparques_reservas = $data_reservas['ecoparques'] ?? [];
        // Asistencias (ingresos)
        $data_ingresos = $this->service->comparativoIngresos($anio.'-01-01', $anio.'-12-31');
        $tabla_ingresos = $data_ingresos['tabla'] ?? [];
        $labels_ingresos = $data_ingresos['labels'] ?? [];
        $ecoparques_ingresos = $data_ingresos['ecoparques'] ?? [];
        // Visitas por país
        $data_paises = $this->service->visitasPorPais($anio);
        // Asistencias por horario (rango anual)
        $data_asistencias_horario = $this->service->asistenciasPorEcoparqueYHorario($anio.'-01-01', $anio.'-12-31');
        // Pasamos la estructura completa
            // Pasar todas las tablas a la vista
        $pdf = Pdf::loadView('reportes.excel', [
            'data' => [
                'reservas' => [
                    'tabla' => $tabla_reservas,
                    'labels' => $labels_reservas,
                    'ecoparques' => $ecoparques_reservas
                ],
                'ingresos' => [
                    'tabla' => $tabla_ingresos,
                    'labels' => $labels_ingresos,
                    'ecoparques' => $ecoparques_ingresos
                ],
                'paises' => $data_paises
                ,'asistencias_horario' => $data_asistencias_horario
            ],
            'tipo' => 'comparativo',
            'ecoparque_nombre' => null,
            'fecha_inicio' => $anio.'-01-01',
            'fecha_fin' => $anio.'-12-31',
            // 'chart_base64' => $request->input('chart_base64') // Si se provee desde el frontend
        ])->setPaper('a4', 'landscape');
        return $pdf->download('comparativo_ecoparques_'.$anio.'.pdf');
    }
    protected $service;
    public function __construct(ReporteGestionService $service)
    {
        $this->service = $service;
    }

    public function historicoOcupacion(Request $request)
    {
        $data = $this->service->historicoOcupacion($request->desde, $request->hasta);
        return response()->json($data);
    }

    public function comparativoEcoparques(Request $request)
    {
        $data = $this->service->comparativoEcoparques($request->desde, $request->hasta);
        return response()->json($data);
    }

    /**
     * API: Visitas por país
     */
    public function visitasPorPais(Request $request)
    {
        $data = $this->service->visitasPorPais($request->get('anio'));
        return response()->json($data);
    }

    /**
     * API: Asistencias por ecoparque y por horario (rango de fechas)
     */
    public function asistenciasPorEcoparqueYHorario(Request $request)
    {
        $inicio = $request->get('fecha_inicio');
        $fin = $request->get('fecha_fin');
        $data = $this->service->asistenciasPorEcoparqueYHorario($inicio, $fin);
        return response()->json($data);
    }
}
