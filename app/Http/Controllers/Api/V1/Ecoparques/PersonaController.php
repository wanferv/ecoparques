<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use App\Services\Ecoparques\PersonaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class PersonaController extends Controller
{
    protected $personaService;

    public function __construct(PersonaService $personaService)
    {
        $this->personaService = $personaService;
    }

    public function buscarPersona(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tipo_identificacion_id' => 'required|integer',
            'numero_identificacion'  => 'required|string|max:191',
        ]);

        if ($validator->fails()) {
            return response()->json(['messages' => $validator->errors()], 422);
        }
        
        $persona = $this->personaService->buscarPersona(
            $request->tipo_identificacion_id,
            $request->numero_identificacion
        );

        if (!$persona) {
            return response()->json(['message' => 'Persona no encontrada'], 404);
        }

        return response()->json($persona);
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $isBatch = isset($input['personas']) && is_array($input['personas']);

        try {
            if ($isBatch) {
                $result = $this->personaService->storeBatch($input['personas']);
                return response()->json($result, !empty($result['errores']) ? 207 : 201);
            } else {
                $result = $this->personaService->storeSingle($input);
                if (isset($result['errors'])) {
                    return response()->json(['messages' => $result['errors']], 422);
                }
                return response()->json($result, 201);
            }
        } catch (\Exception $e) {
            Log::error('Error en el controlador: ' . $e->getMessage());
            return response()->json(['message' => 'Ocurrió un error al registrar la persona'], 500);
        }
    }
}