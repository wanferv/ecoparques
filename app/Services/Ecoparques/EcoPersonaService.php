<?php

namespace App\Services\Ecoparques;

use App\Models\EcoPersona;
use Illuminate\Http\Request;

class EcoPersonaService
{
    /**
     * Lista personas con paginación y filtros.
     *
     * @param Request $request
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function listar(Request $request)
    {
         // 💡 Carga las relaciones primero para evitar el problema N+1
         $query = EcoPersona::with([
            'genero', 
            'paisResidencia', 
            'ciudadResidencia', 
            'ocupacion',
            'tipoIdentificacion' // Se agrega para la vista
        ]);
        // Aplica la lógica de búsqueda si está presente
        if ($request->has('buscar')) {
            $busqueda = $request->input('buscar');
            $query->where(function($q) use ($busqueda) {
                $q->where('nombre', 'like', "%{$busqueda}%")
                  ->orWhere('numero_identificacion', 'like', "%{$busqueda}%")
                  ->orWhere('email', 'like', "%{$busqueda}%")
                  ->orWhere('numero_contacto', 'like', "%{$busqueda}%");
            });
        }
        
        // Aplica filtros adicionales
        if ($request->has('genero')) {
            $query->where('genero_id', $request->input('genero'));
        }
        if ($request->has('pais')) {
            $query->where('pais_residencia_id', $request->input('pais'));
        }
        if ($request->has('ciudad')) {
            $query->where('id_ciudad_reside', $request->input('ciudad'));
        }
        if ($request->has('ocupacion')) {
            $query->where('ocupacion_id', $request->input('ocupacion'));
        }

      return $query->paginate(5);

    }
    
    /**
     * Busca personas por un campo específico.
     *
     * @param Request $request
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function buscar(Request $request)
    {
        $request->validate([
            'campo' => 'required|string|in:nombre,numero_identificacion,email,numero_contacto',
            'valor' => 'required|string',
        ]);

        $campo = $request->input('campo');
        $valor = $request->input('valor');

        return EcoPersona::where($campo, 'like', "%{$valor}%")->paginate(15);
    }
    
    /**
     * Crea una nueva persona.
     *
     * @param array $data
     * @return EcoPersona
     */
    public function store(array $data)
    {
        return EcoPersona::create($data);
    }
    
    /**
     * Actualiza una persona existente.
     *
     * @param int $id
     * @param array $data
     * @return EcoPersona
     */
    public function update(int $id, array $data)
    {
        $persona = EcoPersona::findOrFail($id);
        $persona->update($data);
        return $persona;
    }
    
    /**
     * Elimina una persona.
     *
     * @param int $id
     * @return bool|null
     */
    public function destroy(int $id)
    {
        $persona = EcoPersona::findOrFail($id);
        return $persona->delete();
    }
}