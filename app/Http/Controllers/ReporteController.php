<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Ecoparques\ReporteService;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\ReporteExport;
use Illuminate\Support\Str;

class ReporteController extends Controller
{
    protected $service;

    public function __construct(ReporteService $service)
    {
        $this->service = $service;
    }

    public function reservasPorFecha(Request $request)
    {
        return response()->json(
            $this->service->getReservasPorFecha($request->ecoparque_id, $request->fecha)
        );
    }

    public function ingresosHorarios(Request $request)
    {
        return response()->json(
            $this->service->getIngresosHorarios($request->ecoparque_id, $request->fecha)
        );
    }

    public function estadosReservas(Request $request)
    {
        return response()->json(
            $this->service->getEstadosReservas($request->ecoparque_id, $request->fecha)
        );
    }

    public function qrValidados(Request $request)
    {
        return response()->json(
            $this->service->getQrValidados($request->ecoparque_id, $request->fecha)
        );
    }

    public function exportExcel($tipo, Request $request)
    {
        $data = $this->service->getDataForExport($tipo, $request);
        $ecoparque_nombre = null;
        $fecha_inicio = $request->fecha_inicio ?? null;
        $fecha_fin = $request->fecha_fin ?? null;
        if ($tipo === 'operativo' && $request->id_ecoparque) {
            $ecoparque = \App\Models\Ecoparque::find($request->id_ecoparque);
            $ecoparque_nombre = $ecoparque ? $ecoparque->name : null;
        }
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Reporte',
            'operation' => 'exportExcel',
            'action' => 'export',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'tipo' => $tipo, 'ecoparque' => $ecoparque_nombre, 'fecha_inicio' => $fecha_inicio, 'fecha_fin' => $fecha_fin ],
        ]);
        return Excel::download(new ReporteExport($data, $tipo, $ecoparque_nombre, $fecha_inicio, $fecha_fin), "reporte_{$tipo}.xlsx");
    }

    public function exportPdf($tipo, Request $request)
    {
        $data = $this->service->getDataForExport($tipo, $request);
        $ecoparque_nombre = null;
        $fecha_inicio = $request->fecha_inicio ?? null;
        $fecha_fin = $request->fecha_fin ?? null;
        if ($tipo === 'operativo' && $request->id_ecoparque) {
            $ecoparque = \App\Models\Ecoparque::find($request->id_ecoparque);
            $ecoparque_nombre = $ecoparque ? $ecoparque->name : null;
        }
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Reporte',
            'operation' => 'exportPdf',
            'action' => 'export',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'tipo' => $tipo, 'ecoparque' => $ecoparque_nombre, 'fecha_inicio' => $fecha_inicio, 'fecha_fin' => $fecha_fin ],
        ]);
        $pdf = Pdf::loadView('reportes.pdf', compact('data','tipo','ecoparque_nombre','fecha_inicio','fecha_fin'));
        return $pdf->download("reporte_{$tipo}.pdf");
    }

    public function reporteOperativo(Request $request)
    {
        // Validación de parámetros
     /*    $request->validate([
            'id_ecoparque' => 'required|integer|exists:eco_ecoparques,id',
            'fecha_inicio' => 'required|date_format:Y-m-d',
            'fecha_fin' => 'required|date_format:Y-m-d|after_or_equal:fecha_inicio',
        ]);
 */
        $data = $this->service->getReporteOperativo(
            $request->id_ecoparque,
            $request->fecha_inicio,
            $request->fecha_fin
        );

        // Retornar como JSON para consumo por la vista frontend
        return response()->json($data + [
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'id_ecoparque' => $request->id_ecoparque,
        ]);
    }
}
