<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Services\Ecoparques\ReservaService; 

class AccesoController extends Controller
{
    protected $reservaService;

    public function __construct(ReservaService $reservaService)
    {
        $this->reservaService = $reservaService;
    }

    public function registrarAcceso(Request $request)
    {
        // 1. Validar el código QR
        $validator = Validator::make($request->all(), [
            'codigo_unico_reserva' => 'required|string|size:36'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Código de reserva inválido.'], 400);
        }

        $codigo = $request->input('codigo_unico_reserva');
        $tipo_acceso = $request->input('tipo_acceso');

        try {
            // 2. Llamar al servicio para registrar el acceso
            $resultado = $this->reservaService->registrarAcceso($codigo, $tipo_acceso);

            return response()->json($resultado, 200);

        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 404);
        }
    }

    public function mostrarLectorQr()
    {
        return view('ecoparques-acceso');
    }
}