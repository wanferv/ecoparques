<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use App\Http\Requests\Ecoparques\EcoparqueStoreRequest;
use App\Http\Requests\Ecoparques\EcoparqueUpdateRequest;
use App\Http\Resources\Ecoparques\EcoparqueResource;
use App\Models\Ecoparque;
use App\Models\EcoparqueUser;
use App\Services\Ecoparques\EcoparqueService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;


class EcoparqueController extends Controller {
    public function __construct(private EcoparqueService $svc) {}

    public function index(Request $r){
        return EcoparqueResource::collection($this->svc->list($r->get('search')));


    }

    public function store(EcoparqueStoreRequest $req){
        $eco = $this->svc->create($req->validated(), $req->file('imagen_portada'), $req->file('imagen_recomendacion'));
        return new EcoparqueResource($eco->load('horarios'));
    }

    public function show(Ecoparque $ecoparque){
        return new EcoparqueResource($ecoparque->load('horarios'));
    }

    public function update(EcoparqueUpdateRequest $req, Ecoparque $ecoparque): JsonResponse|EcoparqueResource
    {
        $data = $req->validated();

        try {
            $eco = $this->svc->update(
                $ecoparque,
                $data,
                $req->file('imagen_portada'),
                $req->file('imagen_recomendacion')
            );

            if (! $eco) {
                Log::warning('EcoparqueService::update returned null', ['id' => $ecoparque->id ?? null, 'payload' => $data]);
                return response()->json(['message' => 'No se pudo actualizar el ecoparque'], 500);
            }

            return new EcoparqueResource($eco->fresh()->load('horarios'));
        } catch (\Throwable $e) {
            Log::error('Error actualizando ecoparque', [
                'id' => $ecoparque->id ?? null,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['message' => 'Error interno al actualizar ecoparque'], 500);
        }
    }

    public function destroy(Ecoparque $ecoparque){
        $this->svc->delete($ecoparque);
        return response()->json(['deleted'=>true]);
    }


    
     /**
     * Devuelve los ecoparques a los que el usuario tiene permiso para gestionar horarios.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function allEcoparquesHorarios(Request $request)
    {
        //Log::info('Datos del request update:', $request->all());

        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Usuario no autenticado.'], 401);
        }

        $ecoparques = $this->svc->getEcoparquesForHorarios($user);
        
        return response()->json($ecoparques);
    }


    public function ecoparques_por_permisos_metodo(Request $request)
    {
        //Log::info('Datos del request update:', $request->all());

        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Usuario no autenticado.'], 401);
        }

        $ecoparques = $this->svc->getEcoparquesForPermisos($user);
        
        return response()->json($ecoparques);
    }



     /**
     * Devuelve una lista de todos los ecoparques activos para la vista pública.
     *
     * @return JsonResponse
     */
    public function listActiveEcoparques(): JsonResponse
    {
        $ecoparques = Ecoparque::where('activo', true)
                                ->with('horarios') // Opcional, si quieres mostrar horarios
                                ->get([
                                    'id',
                                    'name',
                                    'slug',
                                    'descripcion',
                                    'direccion',
                                    'telefono',
                                    'imagen_portada',
                                    'imagen_recomendacion',
                                    'latitude',
                                    'longitude',
                                    'activo'
                                ]);

        return response()->json(EcoparqueResource::collection($ecoparques));
    }

    
     /**
     * Obtiene el número máximo de reservas que un usuario puede realizar para un ecoparque específico.
     * Este valor se encuentra en la configuración del ecoparque.
     *
     * @param Ecoparque $ecoparque
     * @return JsonResponse
     */
    public function getReservaXUsuario(Ecoparque $ecoparque): JsonResponse
    {
        $limite = $this->svc->getLimiteReservas($ecoparque->id);

        if ($limite === null) {
            return response()->json(['message' => 'No se encontró la configuración de reserva por usuario para este ecoparque.'], 404);
        }

        return response()->json([
            'limite_reservas_por_usuario' => (int) $limite
        ]);
    }


        // Retorna todos los ecoparques activos para select de reportes
    public function allEcoparquesAforo()
    {
        return \App\Models\Ecoparque::where('activo', 1)
            ->get(['id', 'name as nombre']);
    }
    

}
