<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\EcoCiudad;
use Illuminate\Http\JsonResponse;

class LocalizacionController extends Controller
{
    public function getCiudadesPorPais(int $paisId): JsonResponse
    {
        $ciudades = EcoCiudad::select('id_ciudad', 'nombre_ciudad')
                              ->where('id_pais', $paisId)
                              ->orderBy('nombre_ciudad')
                              ->get();

        return response()->json($ciudades);
    }
}