<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use App\Services\DisponibilidadService; // <-- Importa el servicio
use Illuminate\Http\Request;

class DisponibilidadController extends Controller
{
    protected $disponibilidadService;

    public function __construct(DisponibilidadService $disponibilidadService)
    {
        $this->disponibilidadService = $disponibilidadService;
    }

    public function getHorariosAforo(Request $request)
    {
        $request->validate([
            'ecoparque_id' => 'required|integer',
            'fecha' => 'required|date_format:Y-m-d',
        ]);

        $disponibilidad = $this->disponibilidadService->getHorariosAforo(
            $request->input('ecoparque_id'),
            $request->input('fecha')
        );

        if (empty($disponibilidad)) {
             return response()->json(['message' => 'No hay horarios configurados o disponibles'], 404);
        }

        return response()->json($disponibilidad);
    }
}