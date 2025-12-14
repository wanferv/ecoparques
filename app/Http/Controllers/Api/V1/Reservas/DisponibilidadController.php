<?php
namespace App\Http\Controllers\Api\V1\Reservas;

use App\Http\Controllers\Controller;
use App\Services\Ecoparques\EcoparqueService;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;

use App\Http\Requests\Ecoparques\DiasSinServicioStoreRequest;
use App\Models\Ecoparque;


use App\Services\Ecoparques\DisponibilidadService;
use Illuminate\Support\Facades\Log;

class DisponibilidadController extends Controller
{
    public function __construct(
        private EcoparqueService $svc,
        private DisponibilidadService $disponibilidadService 

    ) {}

    public function porFecha(int $ecoparque, Request $r)
    {
        // 💡 Llama al servicio para obtener la disponibilidad real
        $disponibilidad = $this->svc->getDisponibilidadPorFecha($ecoparque, $r->query('fecha'));

        return response()->json($disponibilidad);
    }

    /**
     * Devuelve los horarios activos de un ecoparque.
     *
     * @param int $ecoparque
     * @return \Illuminate\Http\JsonResponse
     */
    public function horarios(int $ecoparque)
    {
        // 💡 Llama al servicio para obtener los horarios reales.
        $horarios = $this->svc->getHorariosActivos($ecoparque);
        return response()->json($horarios);
    }

     /**
     * Obtiene el aforo de un ecoparque para un mes.
     *
     * @param int $ecoparque
     * @param Request $r
     * @return \Illuminate\Http\JsonResponse
     */
    public function aforoPorMes(int $ecoparque, Request $r)
    {
        if (!$r->has('fecha')) {
            return response()->json(['message' => 'Falta el parámetro de fecha.'], 400);
        }

        $aforo = $this->svc->getAforoEspecificoPorMes($ecoparque, $r->query('fecha'));

        return response()->json($aforo);
    }




    /**
     * Elimina un aforo diario por su ID.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteAforoDia(int $id)
    {
        if ($this->svc->deleteAforoDia($id)) {
            return response()->json(['message' => 'Aforo diario eliminado correctamente.']);
        }
        return response()->json(['message' => 'Aforo diario no encontrado.'], 404);
    }

    /**
     * Elimina un aforo por horario por su ID.
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function deleteAforoHorario(int $id)
    {
        if ($this->svc->deleteAforoHorario($id)) {
            return response()->json(['message' => 'Aforo por horario eliminado correctamente.']);
        }
        return response()->json(['message' => 'Aforo por horario no encontrado.'], 404);
    }


    /**
     * Obtiene los días sin servicio de un ecoparque para un mes.
     *
     * @param int $ecoparque
     * @param Request $r
     * @return \Illuminate\Http\JsonResponse
     */
    public function diasSinServicio(int $ecoparque, Request $r)
    {
        if (!$r->has('fecha')) {
            return response()->json(['message' => 'Falta el parámetro de fecha.'], 400);
        }

        $dias = $this->svc->getDiasSinServicioPorMes($ecoparque, $r->query('fecha'));

       

        return response()->json($dias);
    }


    /**
     * Almacena un nuevo registro de día sin servicio.
     *
     * @param DiasSinServicioStoreRequest $request
     * @return JsonResponse
     */
    public function storeDiaSinServicio(DiasSinServicioStoreRequest $request): JsonResponse
    {
        $created = $this->svc->createDiaSinServicio($request->validated());

        if ($created) {
            return response()->json(['message' => 'Día sin servicio agregado con éxito.']);
        }

        return response()->json(['message' => 'No se pudo agregar el día sin servicio.'], 500);
    }

    /**
     * Elimina un registro de día sin servicio.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroyDiaSinServicio(int $id): JsonResponse
    {
        $deleted = $this->svc->deleteDiaSinServicio($id);

        if ($deleted) {
            return response()->json(['message' => 'Día sin servicio eliminado con éxito.']);
        }
        
        return response()->json(['message' => 'No se pudo eliminar el día sin servicio.'], 404);
    }




     /**
     * Devuelve la lista de ecoparques que el usuario puede gestionar para 'dias sin servicio'.
     *
     * @param Request $request // 💡 Agregamos la inyección del objeto Request
     * @return JsonResponse
     */
    public function listForDiasSinServicio(Request $request): JsonResponse
    {
        $user = $request->user(); // 💡 Obtenemos el usuario de la petición

        if (!$user) {
            return response()->json(['message' => 'No autenticado.'], 401);
        }
        
        $ecoparques = $this->svc->getEcoparquesForDiasSinServicio($user);


        return response()->json($ecoparques);
    }

    public function list_ecoparque_relacion_user(Request $request): JsonResponse
    {
        
        Log::info('Datos del permisorequerido:', ['permisorequerido' => $request->permisorequerido]);

        $permisorequerido = $request->permisorequerido; 
        $user = $request->user(); // 💡 Obtenemos el usuario de la petición

        if (!$user) {
            return response()->json(['message' => 'No autenticado.'], 401);
        }
        
        $ecoparques = $this->svc->getListadoecoparquesrelacionpermiso($user,$permisorequerido);


        return response()->json($ecoparques);
    }

    /* Devuelve los días sin servicio para un ecoparque en un mes y año dados.
     *
     * @param int $ecoparqueId
     * @param int $year
     * @param int $month
     * @return JsonResponse
     */
    public function listDiasSinServicioPorMes(int $ecoparqueId, int $year, int $month): JsonResponse
    {
        $dias = $this->svc->getDiasSinServicioPorMes2($ecoparqueId, $year, $month);
        //Log::info('Datos del dias:', ['dias:' => $dias]);


        return response()->json($dias);
    }






     public function aforoPorMesGeneral(Request $request, Ecoparque $ecoparque, EcoparqueService $aforoService)
    {
        $fecha = $request->input('fecha', now()->toDateString());

        // ✅ El controlador ahora solo delega la tarea al servicio
        $aforoCalculado = $aforoService->calcularAforoPorMes($ecoparque, $fecha);
        
        return response()->json($aforoCalculado);
    }


    /**
     * Obtiene los horarios y aforos disponibles para una fecha específica.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getHorariosAforo(Request $request)
    {
        $fecha = $request->query('fecha');
        $ecoparqueId = $request->query('ecoparque_id');

        // Validar que los parámetros existan
        if (!$fecha || !$ecoparqueId) {
            return response()->json(['message' => 'Faltan parámetros de fecha o ecoparque_id.'], 400);
        }

         $data = $this->disponibilidadService->getHorariosAforo($ecoparqueId, $fecha);
        
        return response()->json($data);
    }
    
}