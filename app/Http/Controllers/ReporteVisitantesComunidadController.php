<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ReporteVisitantesComunidadService;

use App\Exports\VisitantesComunidadExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

class ReporteVisitantesComunidadController extends Controller
{
    protected $service;

    public function __construct(ReporteVisitantesComunidadService $service)
    {
        $this->service = $service;
    }

    // API: /api/v1/reportes/visitantes-comunidad
    public function index(Request $request)
    {
        $data = $this->service->getReporte($request->all());
        return response()->json($data);
    }

    // Exportar a Excel
    public function exportExcel(Request $request)
    {
        $data = $this->service->getReporte($request->all());
        $ecoparque_nombre = null;
        if ($request->filled('ecoparque_id')) {
            $eco = \App\Models\Ecoparque::find($request->ecoparque_id);
            $ecoparque_nombre = $eco ? $eco->nombre : null;
        }
        $fecha_inicio = $request->fecha_inicio ?? null;
        $fecha_fin = $request->fecha_fin ?? null;
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'ReporteVisitantesComunidad',
            'operation' => 'exportExcel',
            'action' => 'export',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'ecoparque' => $ecoparque_nombre, 'fecha_inicio' => $fecha_inicio, 'fecha_fin' => $fecha_fin ],
        ]);
        return Excel::download(
            new VisitantesComunidadExport($data, $ecoparque_nombre, $fecha_inicio, $fecha_fin),
            'reporte_visitantes_comunidad.xlsx'
        );
    }

    // Exportar a PDF
    public function exportPdf(Request $request)
    {
        $data = $this->service->getReporte($request->all());
        $ecoparque_nombre = null;
        if ($request->filled('ecoparque_id')) {
            $eco = \App\Models\Ecoparque::find($request->ecoparque_id);
            $ecoparque_nombre = $eco ? $eco->nombre : null;
        }
        $fecha_inicio = $request->fecha_inicio ?? null;
        $fecha_fin = $request->fecha_fin ?? null;
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'ReporteVisitantesComunidad',
            'operation' => 'exportPdf',
            'action' => 'export',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'ecoparque' => $ecoparque_nombre, 'fecha_inicio' => $fecha_inicio, 'fecha_fin' => $fecha_fin ],
        ]);
        $pdf = Pdf::loadView('reportes.visitantes_comunidad_pdf', [
            'data' => $data,
            'ecoparque_nombre' => $ecoparque_nombre,
            'fecha_inicio' => $fecha_inicio,
            'fecha_fin' => $fecha_fin,
        ]);
        return $pdf->download('reporte_visitantes_comunidad.pdf');
    }
}
