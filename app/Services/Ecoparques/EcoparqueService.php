<?php

namespace App\Services\Ecoparques;

use App\Models\Ecoparque;
use App\Repositories\Ecoparques\EcoparqueRepository;
use App\Services\Media\MediaService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

use App\Models\Horario; 
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\EcoparqueUser;
use App\Models\HorarioIngreso;

use App\Models\AforoEspecificoDia;
use App\Models\Reserva;
use App\Models\EcoReserva;

use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;

class EcoparqueService {
    public function __construct(
        private EcoparqueRepository $repo,
        private MediaService $media
    ){}

    public function list(?string $search = null): LengthAwarePaginator
    {
        return Ecoparque::query()
            ->when($search, fn($q,$s)=>$q->where(fn($qq)=>$qq
                ->where('name','like',"%{$s}%")
                ->orWhere('slug','like',"%{$s}%")))
            ->orderBy('name')
            ->paginate(12);
    }

    public function create(array $data, ?UploadedFile $portada, ?UploadedFile $recom): Ecoparque {
        if ($portada) $data['imagen_portada'] = $this->media->storeImage($portada);
        if ($recom)   $data['imagen_recomendacion'] = $this->media->storeImage($recom);
        return $this->repo->create($data);
    }

    public function update(Ecoparque $eco, array $data, ?UploadedFile $portada, ?UploadedFile $recom): Ecoparque {
        if ($portada) {
            $this->media->deleteIfExists($eco->imagen_portada);
            $data['imagen_portada'] = $this->media->storeImage($portada);
        }
        if ($recom) {
            $this->media->deleteIfExists($eco->imagen_recomendacion);
            $data['imagen_recomendacion'] = $this->media->storeImage($recom);
        }
        return $this->repo->update($eco, $data);
    }

    public function delete(Ecoparque $eco): void {
        $this->media->deleteIfExists($eco->imagen_portada);
        $this->media->deleteIfExists($eco->imagen_recomendacion);
        $this->repo->delete($eco);
    }

   

    /** -------- STATS -------- */
    public function stats(Ecoparque $eco, array $data)
    {
        $from = isset($data['from']) ? Carbon::parse($data['from']) : now()->subMonth();
        $to   = isset($data['to'])   ? Carbon::parse($data['to'])   : now();
        $gran = $data['granularity'] ?? 'day'; // hour|day|month|year

        // Ajusta a tu esquema real de reservas/tiquetes
        // Asumimos tabla reservations con: ecoparque_id, created_at, cupos (int)
        $format = match ($gran) {
            'hour'  => '%Y-%m-%d %H:00:00',
            'day'   => '%Y-%m-%d',
            'month' => '%Y-%m',
            'year'  => '%Y',
            default => '%Y-%m-%d',
        };

        $rows = DB::table('reservations')
            ->selectRaw("DATE_FORMAT(created_at,'{$format}') as bucket,
                         COUNT(*) as reservas,
                         COALESCE(SUM(cupos),0) as cupos")
            ->where('ecoparque_id',$eco->id)
            ->whereBetween('created_at', [$from, $to])
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        return [
            'ecoparque' => $eco->only(['id','name','slug']),
            'from' => $from->toDateTimeString(),
            'to'   => $to->toDateTimeString(),
            'granularity' => $gran,
            'series' => $rows,
        ];
    }

    /** -------- DISPONIBILIDAD POR FECHA -------- */
    public function disponibilidadPorFecha(Ecoparque $eco, string $fechaISO)
    {
        $fecha = Carbon::parse($fechaISO)->toDateString();

        // Cupo base del ecoparque (campos según tu modelo)
        $cupoDiario = (int)($eco->cupo_diario ?? 0);

        // Horarios activos del ecoparque
        $horarios = $eco->horarios()
            ->where('activo', true)
            ->orderBy('horario')
            ->get(['id','horario','aforo']);

        // Ocupación del día por horario (ajusta a tu esquema de reservas)
        $ocupaciones = DB::table('eco_reservas')
            ->select('horario_id', DB::raw('COALESCE(SUM(cupos),0) as usados'))
            ->where('ecoparque_id', $eco->id)
            ->whereDate('fecha', $fecha)               // si tu tabla usa 'fecha'
            ->groupBy('horario_id')
            ->pluck('usados', 'horario_id');           // [horario_id => usados]

        $detalle = $horarios->map(function($h) use ($ocupaciones){
            $usado = (int)($ocupaciones[$h->id] ?? 0);
            $disp  = max(0, (int)$h->aforo - $usado);
            return [
                'id'         => $h->id,
                'horario'    => $h->horario,
                'aforo'      => (int)$h->aforo,
                'ocupado'    => $usado,
                'disponible' => $disp,
            ];
        })->values();

        return [
            'ecoparque'   => $eco->only(['id','name','slug']),
            'fecha'       => $fecha,
            'cupo_diario' => $cupoDiario,
            'horarios'    => $detalle,
        ];
    }


    /**
     * Devuelve los ecoparques a los que un usuario tiene permiso para gestionar horarios.
     *
     * @param User $user El usuario autenticado.
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function getEcoparquesForHorarios(User $user)
    {
        // 1. Encontrar los registros de la tabla intermedia para el usuario actual.
        $ecoparqueUsers = EcoparqueUser::where('user_id', $user->id)
            ->get(['ecoparque_id', 'permissions']);

        // 2. Filtrar solo los que tienen el permiso 'gestionar_horarios_eco'.
        $authorizedEcoparqueIds = [];
        foreach ($ecoparqueUsers as $item) {
            if ($item) {
                $permissions = $item->permissions;

                if (is_array($permissions) && in_array('gestionar_horarios_eco', $permissions)) {
                    $authorizedEcoparqueIds[] = $item->ecoparque_id;
                }
            }
        }

         // Asumiendo que un super_admin siempre tiene acceso a todo.
        // Si no tienes un rol de super_admin, puedes omitir esta parte.
        if ($user->hasRole('super_admin')) {
             $authorizedEcoparqueIds = Ecoparque::pluck('id')->toArray();
        }
        
        // 3. Obtener los detalles de los ecoparques autorizados.
        return Ecoparque::whereIn('id', $authorizedEcoparqueIds)
            ->get(['id', 'name']);
    }



      /**
     * Devuelve los ecoparques a los que un usuario tiene permiso para gestionar horarios.
     *
     * @param User $user El usuario autenticado.
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function getEcoparquesForPermisos(User $user)
    {
        // 1. Encontrar los registros de la tabla intermedia para el usuario actual.
        $ecoparqueUsers = EcoparqueUser::where('user_id', $user->id)
            ->get(['ecoparque_id', 'permissions']);

        // 2. Filtrar solo los que tienen el permiso 'gestionar_horarios_eco'.
        $authorizedEcoparqueIds = [];
        foreach ($ecoparqueUsers as $item) {
            if ($item) {
                $permissions = $item->permissions;

                if (is_array($permissions) && in_array('ver_reservas', $permissions)) {
                    $authorizedEcoparqueIds[] = $item->ecoparque_id;
                }
            }
        }

         // Asumiendo que un super_admin siempre tiene acceso a todo.
        // Si no tienes un rol de super_admin, puedes omitir esta parte.
        if ($user->hasRole('super_admin')) {
             $authorizedEcoparqueIds = Ecoparque::pluck('id')->toArray();
        }
        
        // 3. Obtener los detalles de los ecoparques autorizados.
        return Ecoparque::whereIn('id', $authorizedEcoparqueIds)
            ->get(['id', 'name']);
    }


    /**
     * Devuelve los ecoparques a los que un usuario tiene permiso para gestionar el aforo.
     *
     * @param User $user El usuario autenticado.
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function getEcoparquesForAforo(User $user)
    {
        // 1. Encontrar los registros de la tabla intermedia para el usuario actual.
        $ecoparqueUsers = EcoparqueUser::where('user_id', $user->id)
            ->get(['ecoparque_id', 'permissions']);

        // 2. Filtrar solo los que tienen el permiso 'gestionar_aforo_eco'.
        $authorizedEcoparqueIds = [];
        foreach ($ecoparqueUsers as $item) {
            if ($item) {
                $permissions = $item->permissions;
                
                if (is_array($permissions) && in_array('gestionar_aforo_eco', $permissions)) {
                    $authorizedEcoparqueIds[] = $item->ecoparque_id;
                }
            }
        }
        
        // 3. Obtener los detalles de los ecoparques autorizados.
        return Ecoparque::whereIn('id', $authorizedEcoparqueIds)
            ->get(['id', 'name']);
    }



    /**
     * Calcula la disponibilidad de un ecoparque para una fecha específica.
     *
     * @param int $ecoparqueId
     * @param string $fechaISO
     * @return array
     */
    public function getDisponibilidadPorFecha(int $ecoparqueId, string $fechaISO)
    {
        $fecha = Carbon::parse($fechaISO)->toDateString();

        $eco = Ecoparque::find($ecoparqueId);

        // Si no se encuentra el ecoparque, devolvemos datos vacíos.
        if (!$eco) {
            return [
                'ecoparque' => $ecoparqueId,
                'fecha' => $fecha,
                'cupo_diario' => 0,
                'horarios' => []
            ];
        }

        // 1. Cupo base del ecoparque
        $cupoDiario = (int)($eco->cupo_diario ?? 0);

        // 2. Horarios activos del ecoparque
        $horarios = $eco->horarios()->where('activo', true)
            ->orderBy('horario')
            ->get(['id', 'horario', 'aforo']);

        // 3. Ocupación del día por horario
        $ocupaciones = DB::table('reservations')
            ->select('horario_id', DB::raw('COALESCE(SUM(cupos), 0) as usados'))
            ->where('ecoparque_id', $eco->id)
            ->whereDate('fecha_reserva', $fecha) // Asumo que tu tabla de reservas tiene una columna 'fecha_reserva'
            ->groupBy('horario_id')
            ->pluck('usados', 'horario_id');

        // 4. Calcular la disponibilidad por horario
        $detalleHorarios = $horarios->map(function ($h) use ($ocupaciones) {
            $usado = (int)($ocupaciones[$h->id] ?? 0);
            $disp = max(0, (int)$h->aforo - $usado);
            return [
                'id' => $h->id,
                'horario' => $h->horario,
                'aforo' => (int)$h->aforo,
                'ocupado' => $usado,
                'disponible' => $disp
            ];
        });

        return [
            'ecoparque' => $eco->id,
            'fecha' => $fecha,
            'cupo_diario' => $cupoDiario, // Aquí puedes sumar los cupos de cada horario
            'horarios' => $detalleHorarios
        ];
    }


    /**
     * Obtiene todos los horarios activos de un ecoparque.
     *
     * @param int $ecoparqueId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getHorariosActivos(int $ecoparqueId)
    {
        $ecoparque = Ecoparque::find($ecoparqueId);
        
        // Si el ecoparque no existe, devolvemos una colección vacía.
        if (!$ecoparque) {
            return collect();
        }
        
        return $ecoparque->horarios()
            ->where('activo', true) 
            ->get(['id', 'horario']);
    }



    /**
     * Obtiene el aforo específico de un ecoparque para un mes.
     *
     * @param int $ecoparqueId
     * @param string $fechaISO
     * @return array
     */
    public function getAforoEspecificoPorMes(int $ecoparqueId, string $fechaISO)
    {
        $fecha = Carbon::parse($fechaISO);
        $inicioDelMes = $fecha->startOfMonth()->toDateString();
        $finDelMes = $fecha->endOfMonth()->toDateString();

        // Obtener aforos diarios del mes
        $aforosDiarios = DB::table('eco_aforo_especifico_dia')
            ->where('id_ecoparque', $ecoparqueId)
            ->whereBetween('fecha', [$inicioDelMes, $finDelMes])
            ->orderBy('fecha')
            ->get();

        // Obtener aforos por horario del mes
        $aforosHorarios = DB::table('eco_aforo_especifico_dia_horario')
            ->where('id_ecoparque', $ecoparqueId)
            ->whereBetween('fecha', [$inicioDelMes, $finDelMes])
            ->get();

        // Obtener todos los horarios para optimizar consultas
        $horarios = HorarioIngreso ::all(['id', 'horario'])->keyBy('id');

        // Estructurar los datos por fecha para la vista
        $resultados = [];

        foreach ($aforosDiarios as $aforoDia) {
            $fecha = $aforoDia->fecha;
            if (!isset($resultados[$fecha])) {
                $resultados[$fecha] = [
                    'fecha' => $fecha,
                    'cupo_diario' => $aforoDia->aforo,
                    'id_aforo_dia' => $aforoDia->id,
                    'horarios' => []
                ];
            } else {
                $resultados[$fecha]['cupo_diario'] = $aforoDia->aforo;
                $resultados[$fecha]['id_aforo_dia'] = $aforoDia->id;
            }
        }

        foreach ($aforosHorarios as $aforoHorario) {
            $fecha = $aforoHorario->fecha;
            $id_horario = $aforoHorario->id_horario;
            
            if (isset($horarios[$id_horario])) {
                $horarioDetalle = [
                    'id' => $aforoHorario->id,
                    'id_horario' => $id_horario,
                    'horario' => $horarios[$id_horario]->horario,
                    'aforo' => (int)$aforoHorario->aforo,
                ];

                if (!isset($resultados[$fecha])) {
                    $resultados[$fecha] = [
                        'fecha' => $fecha,
                        'cupo_diario' => 0,
                        'id_aforo_dia' => null,
                        'horarios' => []
                    ];
                }
                $resultados[$fecha]['horarios'][] = $horarioDetalle;
            }
        }

        return array_values($resultados);
    }




    /**
     * Elimina un aforo diario.
     * @param int $id
     * @return bool
     */
    public function deleteAforoDia(int $id): bool
    {
        return DB::table('eco_aforo_especifico_dia')->where('id', $id)->delete() > 0;
    }

    /**
     * Elimina un aforo por horario.
     * @param int $id
     * @return bool
     */
    public function deleteAforoHorario(int $id): bool
    {
        return DB::table('eco_aforo_especifico_dia_horario')->where('id', $id)->delete() > 0;
    }



    /**
     * Obtiene los días sin servicio de un ecoparque para un mes específico.
     *
     * @param int $ecoparqueId
     * @param string $fechaISO
     * @return array
     */
    public function getDiasSinServicioPorMes(int $ecoparqueId, string $fechaISO)
    {
        $fecha = Carbon::parse($fechaISO);
        $inicioDelMes = $fecha->startOfMonth()->toDateString();
        $finDelMes = $fecha->endOfMonth()->toDateString();

        $diasSinServicio = DB::table('eco_dias_sin_servicio')
            ->where('id_ecoparque', $ecoparqueId)
            ->whereBetween('fecha', [$inicioDelMes, $finDelMes])
            ->get();
            
        return $diasSinServicio->toArray();
    }

     /**
     * Crea un nuevo registro de día sin servicio.
     *
     * @param array $data
     * @return bool
     */
    public function createDiaSinServicio(array $data): bool
    {
        try {
            DB::table('eco_dias_sin_servicio')->insert([
                'id_ecoparque' => $data['ecoparque_id'],
                'fecha'        => $data['fecha'],
                'id_horario'   => $data['id_horario'] ?? null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);
            return true;
        } catch (\Exception $e) {
            \Log::error('Error creando día sin servicio: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina un registro de día sin servicio por ID.
     *
     * @param int $id
     * @return bool
     */
    public function deleteDiaSinServicio(int $id): bool
    {
        return DB::table('eco_dias_sin_servicio')->where('id', $id)->delete();
    }

     public function getEcoparquesForDiasSinServicio(User $user)
    {
        // 1. Encontrar los registros de la tabla intermedia para el usuario actual.
        $ecoparqueUsers = EcoparqueUser::where('user_id', $user->id)
            ->get(['ecoparque_id', 'permissions']);

        // 2. Filtrar solo los que tienen el permiso 'dias_sin_servicio'.
        $authorizedEcoparqueIds = [];
        foreach ($ecoparqueUsers as $item) {
            if ($item) {
                $permissions = $item->permissions;
                
                if (is_array($permissions) && in_array('dias_sin_servicio', $permissions)) {
                    $authorizedEcoparqueIds[] = $item->ecoparque_id;
                }
            }
        }
        
        // 3. Obtener los detalles de los ecoparques autorizados.
        return Ecoparque::whereIn('id', $authorizedEcoparqueIds)
            ->get(['id', 'name']);
    }


     public function getListadoecoparquesrelacionpermiso(User $user,$permisorequerido)
    {
        // 1. Encontrar los registros de la tabla intermedia para el usuario actual.
        $ecoparqueUsers = EcoparqueUser::where('user_id', $user->id)
            ->get(['ecoparque_id', 'permissions']);

        // 2. Filtrar solo los que tienen el permiso 'dias_sin_servicio'.
        $authorizedEcoparqueIds = [];
        foreach ($ecoparqueUsers as $item) {
            if ($item) {
                $permissions = $item->permissions;
                
                if (is_array($permissions) && in_array($permisorequerido, $permissions)) {
                    $authorizedEcoparqueIds[] = $item->ecoparque_id;
                }
            }
        }
        
        // 3. Obtener los detalles de los ecoparques autorizados.
        return Ecoparque::whereIn('id', $authorizedEcoparqueIds)
            ->get(['id', 'name']);
    }

      
     /**
     * Obtiene los días sin servicio para un ecoparque en un mes y año dados.
     *
     * @param int $ecoparqueId
     * @param int $year
     * @param int $month
     * @return \Illuminate\Support\Collection
     */
    public function getDiasSinServicioPorMes2(int $ecoparqueId, int $year, int $month): \Illuminate\Support\Collection
    {
         return DB::table('eco_dias_sin_servicio AS dss')
                 ->leftJoin('eco_horarios_ingreso AS h', 'dss.id_horario', '=', 'h.id') // 💡 Unir con la tabla de horarios
                 ->where('dss.id_ecoparque', $ecoparqueId)
                 ->whereYear('dss.fecha', $year)
                 ->whereMonth('dss.fecha', $month)
                 ->select('dss.id', 'dss.fecha', 'h.horario') // 💡 Seleccionar la descripción del horario
                 ->get();
    }



    public function calcularAforoPorMes(Ecoparque $ecoparque, $fecha)
    {

      /*   DB::listen(function ($query) {
            Log::info("SQL ejecutado: " . $query->sql);
            Log::info("Bindings: " . json_encode($query->bindings));
        }); */


        $startOfMonth = Carbon::parse($fecha)->startOfMonth();
        $endOfMonth = Carbon::parse($fecha)->endOfMonth();

        // 1. Obtener el cupo_diario base del ecoparque
        $cupoDiarioBase = $ecoparque->cupo_diario;


        // Obtener los aforos específicos y las reservas del mes
        $aforosEspecificos = AforoEspecificoDia::where('id_ecoparque', $ecoparque->id)
            ->whereBetween('fecha', [$startOfMonth, $endOfMonth])
            ->get()
            ->keyBy('fecha');

       // Log::info("cupoDiarioBase:".$cupoDiarioBase." - fecha:".$fecha);

            
        $reservas = Reserva::where('id_ecoparque', $ecoparque->id)
            ->whereBetween('fecha', [$startOfMonth, $endOfMonth])
            ->selectRaw('fecha, COUNT(*) as total_reservas')
            ->groupBy('fecha')
            ->get()
            ->keyBy('fecha');

        $period = CarbonPeriod::create($startOfMonth, '1 day', $endOfMonth);
        $aforoPorDia = [];

        foreach ($period as $date) {
            $dateStr = $date->toDateString();
            
            // 2. Determinar el cupo del día (si hay aforo específico, lo usamos)
            $aforoDia = $aforosEspecificos->get($dateStr);
            $cupoDelDia = $aforoDia ? $aforoDia->aforo : $cupoDiarioBase;

           // Log::info("aforoDia:".$aforoDia." - cupoDelDia:".$cupoDelDia." - dateStr:".$dateStr);

            // 3. Restar las reservas existentes
            $totalReservas = $reservas->get($dateStr) ? $reservas->get($dateStr)->total_reservas : 0;
            $cuposDisponibles = max(0, $cupoDelDia - $totalReservas);

            //  Log::info("totalReservas:".$totalReservas." - cuposDisponibles:".$cuposDisponibles);

            $aforoPorDia[] = [
                'fecha' => $dateStr,
                'cupo_diario' => $cupoDelDia,
                'total_reservas' => $totalReservas,
                'cupos_disponibles' => $cuposDisponibles,
            ];
        }

        return $aforoPorDia;
    }



    /**
     * Obtiene el límite máximo de reservas que un usuario puede tener activas para un ecoparque.
     * @param int $ecoparqueId
     * @return int|null
     */
    public function getLimiteReservas(int $ecoparqueId): ?int
    {
        $ecoparque = Ecoparque::find($ecoparqueId);
        
        if (!$ecoparque) {
            return null;
        }

        return $ecoparque->reserva_x_usuario;
    }
   

}
