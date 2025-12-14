<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use App\Exports\ReservasExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ReporteReservaController extends Controller
{
    public function generarReporte(Request $request)
    {
        return Excel::download(new ReservasExport($request), 'reporte_reservas.xlsx');
    }
}