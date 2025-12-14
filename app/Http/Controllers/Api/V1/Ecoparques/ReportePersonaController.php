<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use App\Exports\PersonasExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request; // Importa la clase Request

class ReportePersonaController extends Controller
{
    public function generarReporte(Request $request) // 💡 Inyecta la instancia Request
    {
        try {
            // Pasa la instancia de Request al constructor del exportador.
            return Excel::download(new PersonasExport($request), 'reporte_personas.xlsx');
        } catch (\Exception $e) {
            Log::error('Error al generar el reporte: ' . $e->getMessage());
            return response()->json(['message' => 'Ocurrió un error al generar el reporte.'], 500);
        }
    }
}