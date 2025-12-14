<?php

namespace App\Http\Controllers\Api\V1\Ecoparques;

use App\Http\Controllers\Controller;
use App\Services\Ecoparques\PersonaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\EcoReserva;
use App\Services\Ecoparques\ReservaService;
use Symfony\Component\HttpFoundation\Response;

use Illuminate\Database\QueryException; 
use Carbon\Carbon; 
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\AuditLog;



use Illuminate\Database\Eloquent\ModelNotFoundException; // Importar la excepción


class ReservaController extends Controller
{
    protected $reservaService; 
    protected $personaService;

    public function __construct(ReservaService $reservaService, PersonaService $personaService)
    {
        $this->reservaService = $reservaService;
        $this->personaService = $personaService;
    }



    /**
     * Devuelve una lista de reservas.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
      Log::info('Datos del request update:', $request->all());
            
        try {
            $reservas = $this->reservaService->listarReservas($request);
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'index',
                'action' => 'listar',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => [],
            ]);
            return response()->json($reservas);
        } catch (\Exception $e) {
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'index',
                'action' => 'listar',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => false,
                'changes' => ['error' => $e->getMessage()],
            ]);
            return response()->json(['message' => 'Error al listar las reservas: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Devuelve una reserva por su ID.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
         	  //  Log::info('Datos del id:', ['id' => $id]);

        try {
            $reserva = $this->reservaService->obtenerReserva($id);
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'show',
                'action' => 'ver',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name,
                'client_ip' => request()->ip(),
                'route' => request()->path(),
                'method' => request()->method(),
                'success' => true,
                'changes' => ['id' => $id],
            ]);
            if (!$reserva) {
                return response()->json(['message' => 'Reserva no encontrada'], 404);
            }
            return response()->json($reserva);
        } catch (\Exception $e) {
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'show',
                'action' => 'ver',
                'user_id' => optional(request()->user())->id,
                'username' => optional(request()->user())->name,
                'client_ip' => request()->ip(),
                'route' => request()->path(),
                'method' => request()->method(),
                'success' => false,
                'changes' => ['id' => $id, 'error' => $e->getMessage()],
            ]);
            return response()->json(['message' => 'Error al obtener la reserva: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $reservas = [];
      	 //   Log::info('Datos del request yalex:', $request->all());

        
        // 1. Validar todos los datos, incluyendo los campos de cada persona
        $validator = Validator::make($request->all(), [
            'id_ecoparque' => 'required|integer|exists:eco_ecoparques,id',
            'fecha'        => 'required|date_format:Y-m-d',
            'id_horario'   => 'required|integer|exists:eco_horarios_ingreso,id',
            'personas'     => 'required|array|min:1',
            'personas.*.email' => 'nullable|email|max:191',
            'personas.*.numero_identificacion' => 'required|string|max:191',
            'personas.*.tipo_identificacion_id' => 'required|integer|exists:eco_tipos_identificacion,id',
            'personas.*.nombre' => 'required|string|max:191',
            'personas.*.fecha_nacimiento' => 'nullable|date_format:Y-m-d',
            'personas.*.genero_id' => 'nullable|integer|exists:eco_generos,id',
            'personas.*.ocupacion_id' => 'nullable|integer|exists:eco_ocupaciones,id',
            'personas.*.pais_residencia_id' => 'nullable|integer|exists:eco_paises,id',
            'personas.*.id_ciudad_reside' => 'nullable|integer|exists:eco_ciudades,id_ciudad',
        ]);

        if ($validator->fails()) {
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'store',
                'action' => 'create',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => false,
                'changes' => ['validation' => $validator->errors()],
            ]);
            return response()->json(['messages' => $validator->errors()], 422);
        }
        
         // 2. Obtener los IDs de las personas que ya están registradas
        $personasIds = [];
        $nombres = [];
        foreach ($request->input('personas') as $personaData) {
            $persona = $this->personaService->buscarPersona($personaData['tipo_identificacion_id'], $personaData['numero_identificacion']);
            
            if (!$persona) {
                return response()->json(['message' => 'Una de las personas no está registrada.'], 404);
            }
            $personasIds[] = $persona->id;
            $nombres[] = $persona->nombre;
        }

           	   // Log::info('Datos del nombres:', ['nombres' => $nombres]);


        try {
            // 3. Crear la reserva
            $reservas = $this->reservaService->store([
                'id_ecoparque' => $request->input('id_ecoparque'),
                'fecha'        => $request->input('fecha'),
                'id_horario'   => $request->input('id_horario'),
                'personas'     => $personasIds ,
                'nombre'     => $nombres
            ]);
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'store',
                'action' => 'create',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => ['reservas' => $reservas],
            ]);
            return response()->json([
                'message' => 'Reserva(s) creada(s) con éxito.',
                'reservas' => $reservas
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error al procesar la reserva: ' . $e->getMessage());
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'store',
                'action' => 'create',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => false,
                'changes' => ['error' => $e->getMessage()],
            ]);
            // CORRECCIÓN CLAVE: Verificar si la excepción fue lanzada por el servicio
            if ($e->getCode() === 409) {
                return response()->json(['message' => $e->getMessage()], 409);
            }
            return response()->json([
                'message' => 'Ocurrió un error inesperado al procesar la reserva.',
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Confirma (o actualiza) múltiples reservas por IDs enviados desde el frontend.
     * Espera: { reservas: [id1, id2, ...], nuevo_estado?: int }
     */
    public function confirmarGrupo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservas' => 'required|array|min:1',
            'reservas.*' => 'required|integer|exists:eco_reservas,id',
            'nuevo_estado' => 'nullable|integer|exists:eco_estado_reserva,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Datos inválidos.', 'errors' => $validator->errors()], 422);
        }

        $ids = $request->input('reservas');
        $nuevoEstado = $request->input('nuevo_estado', 3); // por defecto marcar como 3 (ingresado)

        try {
            $updated = $this->reservaService->confirmarGrupo($ids, (int)$nuevoEstado);
            return response()->json(['message' => "{$updated} reserva(s) actualizada(s)."], 200);
        } catch (\Exception $e) {
            Log::error('Error al confirmar grupo de reservas: ' . $e->getMessage());
            return response()->json(['message' => 'Ocurrió un error al actualizar las reservas.'], 500);
        }
    }

    /**
     * Registra la salida (hora_salida) para un grupo de reservas y actualiza el estado a 4.
     * Espera: { reservas: [id1, id2, ...], nuevo_estado?: int }
     */
    public function registrarSalidaGrupo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'reservas' => 'required|array|min:1',
            'reservas.*' => 'required|integer|exists:eco_reservas,id',
            'nuevo_estado' => 'nullable|integer|exists:eco_estado_reserva,id'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Datos inválidos.', 'errors' => $validator->errors()], 422);
        }

        $ids = $request->input('reservas');
        $nuevoEstado = $request->input('nuevo_estado', 4); // por defecto marcar como 4 (salida)

        try {
            $updated = $this->reservaService->registrarSalidaGrupo($ids, (int)$nuevoEstado);
            return response()->json(['message' => "{$updated} reserva(s) actualizada(s)."], 200);
        } catch (\Exception $e) {
            Log::error('Error al registrar salida de grupo de reservas: ' . $e->getMessage());
            return response()->json(['message' => 'Ocurrió un error al actualizar las reservas.'], 500);
        }
    }

     //  Método para recuperar el ticket desde el frontend
    public function recuperarTicket(Request $request)
    {
        // 1. Validar la entrada del usuario
        $validator = Validator::make($request->all(), [
            'id_ecoparque'   => 'required|integer|exists:eco_ecoparques,id',
            'cedula'         => 'required|string|max:50',
            'fecha_nacimiento' => 'required|date_format:Y-m-d'
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'Datos de entrada no válidos.'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        try {
            // 2. Llamar al servicio para encontrar el ticket
            $reserva = $this->reservaService->findLastTicket(
                $request->id_ecoparque,
                $request->cedula,
                $request->fecha_nacimiento
            );
            
            // 3. Devolver el objeto de reserva encontrado
            return response()->json($reserva, Response::HTTP_OK);
            
        } catch (ModelNotFoundException $e) {
            // ✅ Error 404: No se encontró la persona o la reserva
            return response()->json(['message' => 'No se encontró un ticket con los datos proporcionados.'], Response::HTTP_NOT_FOUND);
        } catch (\Exception $e) {
            // ✅ Error 500: Error genérico del servidor
            Log::error('Error al recuperar ticket: ' . $e->getMessage());
            return response()->json(['message' => 'Ocurrió un error en el servidor.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function cancelar(Request $request)
    {
        // 1. Validar el código de reserva
        $validator = Validator::make($request->all(), [
            'codigo_unico_reserva' => 'required|string|size:36' // Tamaño de un UUID
        ]);

        if ($validator->fails()) {
            return response()->json(['message' => 'El código de reserva es inválido.'], Response::HTTP_BAD_REQUEST);
        }

        try {
            // 2. Llamar al servicio para procesar la cancelación
            $this->reservaService->cancelarReserva($request->codigo_unico_reserva);
            
            return response()->json(['message' => 'Reserva cancelada exitosamente.'], Response::HTTP_OK);
            
        } catch (ModelNotFoundException $e) {
            // Error 404: No se encontró la reserva
            return response()->json(['message' => 'El código de reserva no es válido.'], Response::HTTP_NOT_FOUND);
        } catch (\InvalidArgumentException $e) {
            // Error 400: La reserva no cumple las condiciones para ser cancelada
            return response()->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        } catch (\Exception $e) {
            Log::error('Error al cancelar reserva: ' . $e->getMessage());
            return response()->json(['message' => 'Ocurrió un error en el servidor.'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function buscarPorCodigo(string $codigoUnico)
    {
        try {

            Log::info('Datos del codigo unico:', [$codigoUnico]);
            // Buscar la reserva con sus relaciones
            $reserva = EcoReserva::with('ecoparque', 'horario')->where('codigo_unico_reserva', $codigoUnico)->firstOrFail();
            
            // Validar si la reserva puede ser cancelada (estado 1 y fecha posterior a la actual)
            if ($reserva->id_estado_reserva != 1) {
                throw new \InvalidArgumentException('Esta reserva ya fue cancelada.');
            }

            if (Carbon::parse($reserva->fecha)->lt(Carbon::today())) {
                throw new \InvalidArgumentException('No se puede cancelar una reserva cuya fecha de visita ya ha pasado.');
            }

            return response()->json($reserva, Response::HTTP_OK);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Reserva no encontrada.'], Response::HTTP_NOT_FOUND);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }




    /**
     * Actualiza una reserva existente.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {

     Log::info('Datos del request update:', $request->all());

        // Validar los datos de entrada
        $validator = Validator::make($request->all(), [
            'id_ecoparque' => 'sometimes|integer|exists:eco_ecoparques,id',
            'fecha'        => 'sometimes|date_format:Y-m-d',
            'id_horario'   => 'sometimes|integer|exists:eco_horarios_ingreso,id',
            'id_estado_reserva' => 'sometimes|integer|exists:eco_estado_reserva,id',    
        ]);

        if ($validator->fails()) {
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'update',
                'action' => 'update',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => false,
                'changes' => ['validation' => $validator->errors()],
            ]);
            return response()->json(['messages' => $validator->errors()], 422);
        }

        try {
            // Buscar la reserva existente
            $reserva = $this->reservaService->obtenerReserva($id);
            if (!$reserva) {
                return response()->json(['message' => 'Reserva no encontrada'], 404);
            }
            // Actualizar los datos de la reserva
            $updatedReserva = $this->reservaService->actualizarReserva($id, $request->all());
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'update',
                'action' => 'update',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => ['id' => $id, 'changes' => $request->all()],
            ]);
            return response()->json([
                'message' => 'Reserva actualizada con éxito.',
                'reserva' => $updatedReserva
            ], 200);
        } catch (ModelNotFoundException $e) {
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'update',
                'action' => 'update',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => false,
                'changes' => ['id' => $id, 'error' => $e->getMessage()],
            ]);
            return response()->json(['message' => 'Reserva no encontrada.'], 404);
        } catch (\Exception $e) {
            Log::error('Error al actualizar la reserva: ' . $e->getMessage());
            AuditLog::create([
                'correlation_id' => (string) Str::uuid(),
                'channel' => 'admin',
                'service' => 'Reserva',
                'operation' => 'update',
                'action' => 'update',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => false,
                'changes' => ['id' => $id, 'error' => $e->getMessage()],
            ]);
            return response()->json(['message' => 'Ocurrió un error al actualizar la reserva.'], 500);
        }
    }
}