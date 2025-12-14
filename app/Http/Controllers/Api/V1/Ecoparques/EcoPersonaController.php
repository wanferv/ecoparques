<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use App\Models\EcoPersona;
use Illuminate\Http\Request;
use App\Services\Ecoparques\EcoPersonaService;

class EcoPersonaController extends Controller
{
    protected $personaService;

    public function __construct(EcoPersonaService $personaService)
    {
        $this->personaService = $personaService;
    }

    public function index(Request $request)
    {
         $personas = $this->personaService->listar($request);
        return response()->json($personas);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:191',
            'tipo_identificacion_id' => 'required|exists:eco_tipos_identificacion,id',
            'numero_identificacion' => 'required|string|max:191|unique:eco_personas,numero_identificacion',
            'fecha_nacimiento' => 'nullable|date',
            'genero_id' => 'required|exists:eco_generos,id',
            'pais_residencia_id' => 'required|exists:eco_paises,id',
            'id_ciudad_reside' => 'required|integer',
            'id_comuna' => 'nullable|integer',
            'id_barrio' => 'nullable|integer',
            'numero_contacto' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:eco_personas,email',
            'ocupacion_id' => 'required|exists:eco_ocupaciones,id',
        ]);

        $persona = $this->personaService->store($request->all());
        return response()->json($persona, 201);
    }

    public function show($id)
    {
        // 💡 Carga la persona con sus relaciones
        $persona = EcoPersona::with(['genero', 'tipoIdentificacion', 'paisResidencia', 'ciudadResidencia', 'ocupacion'])->findOrFail($id);
        return response()->json($persona);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:191',
            'tipo_identificacion_id' => 'required|exists:eco_tipos_identificacion,id',
            'numero_identificacion' => 'required|string|max:191|unique:eco_personas,numero_identificacion,' . $id,
            'fecha_nacimiento' => 'nullable|date',
            'genero_id' => 'required|exists:eco_generos,id',
            'pais_residencia_id' => 'required|exists:eco_paises,id',
            'id_ciudad_reside' => 'required|integer',
            'id_comuna' => 'nullable|integer',
            'id_barrio' => 'nullable|integer',
            'numero_contacto' => 'required|string|max:191',
            'email' => 'required|email|max:191|unique:eco_personas,email,' . $id,
            'ocupacion_id' => 'required|exists:eco_ocupaciones,id',
        ]);

        $persona = $this->personaService->update($id, $request->all());
        return response()->json($persona);
    }

    public function destroy($id)
    {
        $this->personaService->destroy($id);
        return response()->json(['message' => 'Persona eliminada con éxito.'], 200);
    }

    public function buscar(Request $request)
    {
        $personas = $this->personaService->buscar($request);
        return response()->json($personas);
    }
}