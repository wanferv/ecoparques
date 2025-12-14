<?php

namespace App\Services\Ecoparques;



use App\Models\EcoReserva;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Database\QueryException; 
use App\Models\EcoPersona;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ReservaService
{
    /**
     * Crea una nueva reserva por cada persona en el array.
     * @param array $data
     * @return array
     */
    public function store(array $data): array
    {
        DB::beginTransaction();
        try {
            $reservas = [];
            
            // 💡 Se eliminan las variables de cupos y persona principal
            // ya que se creará una reserva individual para cada persona

             	  //  Log::info('Datos del data:', ['data' => $data]);


            // 1. Preparar codigo_grupo_reserva: usar el proporcionado por el cliente si existe,
            //    o generar uno compartido para este lote cuando haya más de una persona.
            $codigoGrupo = null;
            if (!empty($data['codigo_grupo_reserva'])) {
                $codigoGrupo = (string) $data['codigo_grupo_reserva'];
            } elseif (is_array($data['personas']) && count($data['personas']) > 1) {
                // Generar un codigo de grupo único para todas las reservas del lote
                $codigoGrupo = (string) Str::uuid();
            }

            // 2. Recorrer el array de personas y crear una reserva para cada una
            foreach ($data['personas'] as $id_persona) {
                $codigoUnico = (string) Str::uuid(); // Generar un nuevo código único para cada reserva

                $reservaData = [
                    'id_ecoparque'         => $data['id_ecoparque'],
                    'id_persona'           => $id_persona,
                    'fecha'                => $data['fecha'],
                    'ip_adress'            => request()->ip(),
                    'codigo_unico_reserva' => $codigoUnico,
                    'id_estado_reserva'    => 1, // Asumiendo que 1 es "Confirmado"
                    'id_horario'           => $data['id_horario'],
                    'cupos'                => 1,
                ];

                // Asignar codigo_grupo_reserva si corresponde
                if ($codigoGrupo) {
                    $reservaData['codigo_grupo_reserva'] = $codigoGrupo;
                }

                $reserva = EcoReserva::create($reservaData);

                $reserva->load('persona');

                $reservas[] = $reserva;
            }

            DB::commit();

            // Retorna el array de objetos de reserva creados.
            return $reservas;
            
        } catch (QueryException $e) {
            DB::rollBack();
            // ✅ CORRECCIÓN CLAVE: Capturar el error de duplicidad y relanzarlo con un mensaje claro
            if ($e->getCode() === '23000') {
                throw new \Exception('Ya existe una reserva para una de las personas en la fecha y horario seleccionados.', 409, $e);
            }
            // Si es otro error de base de datos, relanzar la excepción original
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al crear reserva en el servicio: ' . $e->getMessage());
            throw new \Exception('Ocurrió un error inesperado al procesar su solicitud.');
        }
    }

     //  Método para encontrar el último ticket de una persona
    public function findLastTicket($ecoparqueId, $cedula, $fechaNacimiento)
    {
        // 1. Encontrar a la persona por cédula y fecha de nacimiento.
        //    Si no se encuentra, la excepción `ModelNotFoundException` se lanzará automáticamente
        $persona = EcoPersona::where('numero_identificacion', $cedula)
                          ->whereDate('fecha_nacimiento', $fechaNacimiento)
                          ->firstOrFail();

        // 2. Buscar la última reserva confirmada para esa persona y ecoparque
        $reserva = EcoReserva::with('persona', 'ecoparque', 'horario') // Cargar relaciones
                            ->where('id_ecoparque', $ecoparqueId)
                            ->where('id_persona', $persona->id)
                            ->where('id_estado_reserva', 1) // Estado "Confirmado" o "Nuevo"
                            ->orderBy('created_at', 'desc') // Obtener la más reciente
                            ->firstOrFail();

        return $reserva;
    }


    public function cancelarReserva(string $codigoUnico)
    {
        // 1. Buscar la reserva por el código único.
        //    `firstOrFail()` lanzará una excepción si no la encuentra.
        $reserva = EcoReserva::where('codigo_unico_reserva', $codigoUnico)->firstOrFail();

        // 2. Validar que la reserva esté en estado 1 (nueva/confirmada)
        if ($reserva->id_estado_reserva != 1) {
            throw new \InvalidArgumentException('Esta reserva ya fue cancelada o no está en un estado válido.');
        }

        // 3. Validar que la fecha de la reserva sea posterior a la fecha actual
        $fechaReserva = Carbon::parse($reserva->fecha);
        $fechaActual = Carbon::today(); // Obtiene la fecha actual sin la hora

        if ($fechaReserva->lt($fechaActual)) {
            throw new \InvalidArgumentException('No se puede cancelar una reserva cuya fecha de visita ya ha pasado.');
        }

        // 4. Actualizar el estado a 2 (cancelado) y guardar
        $reserva->id_estado_reserva = 2;
        $reserva->save();
    }




    public function registrarAcceso(string $codigoUnico, string $tipoAcceso)
    {
        $reserva = EcoReserva::where('codigo_unico_reserva', $codigoUnico)->first();
        
        if (!$reserva) {
            throw new \Exception('Ticket no encontrado.', 404);
        }
        
        // Validar que la reserva sea para el día de hoy
        $hoy = Carbon::today()->format('Y-m-d');
        if ($reserva->fecha != $hoy) {
            throw new \InvalidArgumentException('El ticket no es para el día de hoy.');
        }
        
        
            // Lógica de registro (ingreso o salida)
        // 💡 Nota: Ahora la lógica de ingreso solo se ejecutará si el estado es 100 (pagada)
       /*  Log::info('Datos del reserva:', ['reserva:' => $reserva]);
        Log::info('ESTADO reserva:', ['reserva:' => $reserva->id_estado_reserva]);
        Log::info('ESTADO tipoAcceso:', ['tipoAcceso:' => $tipoAcceso]); */


       
        if ($tipoAcceso === 'ingreso') {

            //  VALIDACIÓN: Validar si el ecoparque exige pagos
            // Cargar la relación con el ecoparque
            $reserva->load('ecoparque');

                // Si el ecoparque tiene habilitado los pagos (habilita_pagos == true)
                if ($reserva->ecoparque && $reserva->ecoparque->habilita_pagos) {
                    // Validar que el estado de la reserva sea 100 (Pagada)
                    if ($reserva->id_estado_reserva != 100) {
                        throw new \InvalidArgumentException('El ecoparque exige pago y su reserva no ha sido pagada.');
                    }
                }

                if ($reserva->id_estado_reserva == 100 ||  $reserva->id_estado_reserva == 1) { // Estado 100: Pagada
                    // Registrar Ingreso y la hora de entrada
                    $reserva->id_estado_reserva = 3; // Estado 3: Ingresado
                    $reserva->hora_ingreso = Carbon::now();
                    $reserva->save();
                    $reserva->load('persona');
                    return ['message' => 'Ingreso registrado con éxito para: '.$reserva->persona->nombre, 'estado' => 'ingreso'];
                    
                }elseif ($reserva->id_estado_reserva == 2) { // Estado 2: Cancelado
                    throw new \InvalidArgumentException('El ticket ha sido cancelado.');
                }
                elseif ($reserva->id_estado_reserva == 3) { // Estado 2: Cancelado
                    throw new \InvalidArgumentException('El ingreso Ya se registro - Ticket Utilizado.');
                }
                else {
                    throw new \InvalidArgumentException('Ticket ya ha sido usado o el estado no es válido.');
                }


        } elseif ($tipoAcceso === 'salida') {
             if ($reserva->id_estado_reserva == 3) { // Estado 3: Ingresado
                // Registrar Salida y la hora de salida
                $reserva->id_estado_reserva = 4; // Estado 4: Salió
                $reserva->hora_salida = Carbon::now();
                $reserva->save();
                return ['message' => 'Salida registrada con éxito.', 'estado' => 'salida'];
            } 
            elseif ($reserva->id_estado_reserva == 2) { // Estado 2: Cancelado
                throw new \InvalidArgumentException('El ticket ha sido cancelado.');
            }
            else {
                throw new \InvalidArgumentException('Ticket ya ha sido usado o el estado no es válido.');
            }

        }
       
       
    }

    /**
     * Retorna la ocupación actual (personas dentro) por ecoparque.
     * Devuelve: [{id, name, count}]
     */
    public function ocupacionActualPorEcoparque()
    {
        // Estado 3 = Ingresado
        $rows = \App\Models\EcoReserva::select('id_ecoparque', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
            ->where('id_estado_reserva', 3)
            ->whereNotNull('hora_ingreso')
            ->whereNull('hora_salida')
            ->groupBy('id_ecoparque')
            ->get();

        $ecoparqueIds = $rows->pluck('id_ecoparque')->all();
        $ecoparques = \App\Models\Ecoparque::whereIn('id', $ecoparqueIds)->get()->keyBy('id');

        $result = [];
        foreach ($rows as $r) {
            $ep = $ecoparques->get($r->id_ecoparque);
            $result[] = [
                'id' => $r->id_ecoparque,
                'name' => $ep ? $ep->name : 'Sin nombre',
                'count' => (int)$r->total
            ];
        }

        // Añadir ecoparques con 0 si se desea también
        $allE = \App\Models\Ecoparque::select('id','name')->get();
        $map = collect($result)->keyBy('id');
        $final = [];
        foreach ($allE as $e) {
            $final[] = [
                'id' => $e->id,
                'name' => $e->name,
                'count' => $map->has($e->id) ? $map->get($e->id)['count'] : 0
            ];
        }

        return $final;
    }


     /**
     * Lista las reservas con paginación y filtros.
     *
     * @param Request $request
     * @return \Illuminate\Pagination\LengthAwarePaginator
     */
    public function listarReservas(Request $request)
    {

         /*   DB::listen(function ($query) {
            Log::info("SQL ejecutado: " . $query->sql);
            Log::info("Bindings: " . json_encode($query->bindings));
        }); */


        // 💡 Carga las relaciones primero para evitar el problema N+1
        $query = EcoReserva::with(['ecoparque', 'persona', 'horario', 'estadoReserva']);

        if($request->filled('id_ecoparque')) {
            $query->where('id_ecoparque', $request->input('id_ecoparque'));

            // Búsqueda general
            if ($request->has('buscar')) {
                $busqueda = $request->input('buscar');
                $query->where(function ($q) use ($busqueda) {
                    $q->where('codigo_unico_reserva', 'like', "%{$busqueda}%")
                    ->orWhere('codigo_grupo_reserva', 'like', "%{$busqueda}%")
                    ->orWhereHas('persona', function ($p) use ($busqueda) {
                        $p->where('nombre', 'like', "%{$busqueda}%")
                            ->orWhere('numero_identificacion', 'like', "%{$busqueda}%");
                    })
                    ->orWhereHas('ecoparque', function ($e) use ($busqueda) {
                        $e->where('name', 'like', "%{$busqueda}%");
                    });
                });
            }

            // Filtro por estados (array)
            if ($request->has('estados')) {
                $estados = $request->input('estados');
                if (is_array($estados) && count($estados) > 0) {
                    $query->whereIn('id_estado_reserva', $estados);
                }
            } elseif ($request->has('estado_id')) {
                $query->where('id_estado_reserva', $request->input('estado_id'));
            }

            // Filtro por fecha (intervalo)
            if ($request->filled('fecha_inicio')) {
                $query->where('fecha', '>=', $request->input('fecha_inicio'));
            }
            if ($request->filled('fecha_fin')) {
                $query->where('fecha', '<=', $request->input('fecha_fin'));
            }

            // Filtro por horario
            if ($request->filled('horario')) {
                $query->where('id_horario', $request->input('horario'));
            }

            // Filtro alternativo por ecoparque_id
            if ($request->filled('ecoparque_id')) {
                $query->where('id_ecoparque', $request->input('ecoparque_id'));
            }

        } else {
            // Si no se proporciona ecoparque_id, no devolver nada
            $query->whereNull('id');
        }

        return $query->paginate(5);
    }

    /**
     * Busca una reserva por su ID con sus relaciones.
     *
     * @param int $id
     * @return EcoReserva|null
     */
    public function obtenerReserva(int $id)
    {
        return EcoReserva::with(['ecoparque', 'persona', 'horario'])->find($id);
    }


    /**
     * Actualiza una reserva existente.
     *
     * @param int $id
     * @param array $data
     * @return EcoReserva
     * @throws \Exception
     */
    public function actualizarReserva(int $id, array $data): EcoReserva
    {
        DB::beginTransaction();
        try {
            // Buscar la reserva existente
            $reserva = EcoReserva::findOrFail($id);

            // Actualizar los campos permitidos
            $reserva->fill($data);

            // Guardar los cambios
            $reserva->save();

            DB::commit();

            return $reserva;
        } catch (ModelNotFoundException $e) {
            DB::rollBack();
            throw new \Exception('Reserva no encontrada.', 404);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al actualizar la reserva: ' . $e->getMessage());
            throw new \Exception('Ocurrió un error al actualizar la reserva.');
        }
    }


    /**
     * Confirma (o actualiza) múltiples reservas por IDs.
     * @param array $ids
     * @param int $nuevoEstado
     * @return int cantidad de registros actualizados
     * @throws \Exception
     */
    public function confirmarGrupo(array $ids, int $nuevoEstado = 3): int
    {
        DB::beginTransaction();
        try {
            if ((int)$nuevoEstado === 3) {
                $updated = EcoReserva::whereIn('id', $ids)
                    ->update([
                        'id_estado_reserva' => $nuevoEstado,
                        'hora_ingreso' => Carbon::now()->toDateTimeString()
                    ]);
            } else {
                $updated = EcoReserva::whereIn('id', $ids)
                    ->update(['id_estado_reserva' => $nuevoEstado]);
            }

            DB::commit();
            return $updated;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en ReservaService::confirmarGrupo - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Registra la salida (hora_salida) para un grupo de reservas y actualiza el estado.
     * @param array $ids
     * @param int $nuevoEstado
     * @return int cantidad de registros actualizados
     * @throws \Exception
     */
    public function registrarSalidaGrupo(array $ids, int $nuevoEstado = 4): int
    {
        DB::beginTransaction();
        try {
            if ((int)$nuevoEstado === 4) {
                $updated = EcoReserva::whereIn('id', $ids)
                    ->update([
                        'id_estado_reserva' => $nuevoEstado,
                        'hora_salida' => Carbon::now()->toDateTimeString()
                    ]);
            } else {
                $updated = EcoReserva::whereIn('id', $ids)
                    ->update(['id_estado_reserva' => $nuevoEstado]);
            }

            DB::commit();
            return $updated;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en ReservaService::registrarSalidaGrupo - ' . $e->getMessage());
            throw $e;
        }
    }
    
}