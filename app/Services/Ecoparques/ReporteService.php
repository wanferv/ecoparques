<?php

namespace App\Services\Ecoparques;

use App\Models\EcoReserva;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReporteService
{
    public function getReservasPorFecha($ecoparqueId = null, $fecha = null)
    {
        $query = EcoReserva::with(['ecoparque', 'persona', 'horario', 'estadoReserva'])
            ->when($ecoparqueId, fn($q) => $q->where('id_ecoparque', $ecoparqueId))
            ->when($fecha, fn($q) => $q->whereDate('fecha', $fecha));

        return [
            'total' => $query->count(),
            'reservas' => $query->get()
        ];
    }

    public function getIngresosHorarios($ecoparqueId = null, $fecha = null)
    {
        return EcoReserva::selectRaw('id_horario, COUNT(*) as total')
            ->when($ecoparqueId, fn($q) => $q->where('id_ecoparque', $ecoparqueId))
            ->when($fecha, fn($q) => $q->whereDate('fecha', $fecha))
            ->groupBy('id_horario')
            ->get();
    }

    public function getEstadosReservas($ecoparqueId = null, $fecha = null)
    {
        return EcoReserva::selectRaw('id_estado_reserva, COUNT(*) as total')
            ->when($ecoparqueId, fn($q) => $q->where('id_ecoparque', $ecoparqueId))
            ->when($fecha, fn($q) => $q->whereDate('fecha', $fecha))
            ->groupBy('id_estado_reserva')
            ->pluck('total', 'id_estado_reserva');
    }

    public function getQrValidados($ecoparqueId = null, $fecha = null)
    {
        // Si tienes un campo validado_qr en la tabla eco_reservas, descomenta la siguiente línea:
        // return EcoReserva::selectRaw('COUNT(*) as emitidos, SUM(validado_qr=1) as validados')
        //     ->when($ecoparqueId, fn($q) => $q->where('id_ecoparque', $ecoparqueId))
        //     ->when($fecha, fn($q) => $q->whereDate('fecha', $fecha))
        //     ->first();
        // Si no existe ese campo, retorna null o ajusta según tu lógica:
        return null;
    }

    public function getDataForExport($tipo, $request)
    {
        switch ($tipo) {
            case 'reservas': {
                $data = $this->getReservasPorFecha($request->ecoparque_id, $request->fecha)['reservas'] ?? collect();
                return $data ? $data->toArray() : [];
            }
            case 'ingresos-horarios': {
                $data = $this->getIngresosHorarios($request->ecoparque_id, $request->fecha) ?? collect();
                return $data ? $data->toArray() : [];
            }
            case 'estados-reservas': {
                $data = $this->getEstadosReservas($request->ecoparque_id, $request->fecha) ?? collect();
                return $data ? (is_array($data) ? $data : $data->toArray()) : [];
            }
            case 'qr-validados': {
                $data = $this->getQrValidados($request->ecoparque_id, $request->fecha);
                return $data ? (is_array($data) ? $data : [$data]) : [];
            }
            case 'operativo': {
                $data = $this->getReporteOperativo($request->id_ecoparque, $request->fecha_inicio, $request->fecha_fin) ?? [];
                // Exporta como array plano
                return is_array($data) ? [$data] : [$data ? $data->toArray() : []];
            }
            default:
                return [];
        }
    }

    public function getReporteOperativo($ecoparqueId, $fechaInicio, $fechaFin)
    {
        $reservas = EcoReserva::where('id_ecoparque', $ecoparqueId)
            ->whereBetween('fecha', [$fechaInicio, $fechaFin]);

        $totalActivas = (clone $reservas)->where('id_estado_reserva', 1)->count();

        $ingresosPorHorario = (clone $reservas)
            ->select('id_horario', DB::raw('count(*) as total'))
            ->with('horario')
            ->groupBy('id_horario')
            ->get();

        $estadosReserva = (clone $reservas)
            ->select('eco_reservas.id_estado_reserva', 'eco_estado_reserva.nombre as estado_nombre', DB::raw('count(*) as total'))
            ->join('eco_estado_reserva', 'eco_reservas.id_estado_reserva', '=', 'eco_estado_reserva.id')
            ->groupBy('eco_reservas.id_estado_reserva', 'eco_estado_reserva.nombre')
            ->get();

        $qrStats = (clone $reservas)
            ->select(
                DB::raw('COUNT(*) as emitidos'),
                DB::raw('SUM(CASE WHEN hora_ingreso IS NOT NULL THEN 1 ELSE 0 END) as validados')
            )
            ->first();

        // Indicadores adicionales
        // Ingresos totales: solo reservas con hora_ingreso no null
        $ingresosTotales = (clone $reservas)->whereNotNull('hora_ingreso')->count();

        // Ingresos por horario: solo reservas con hora_ingreso no null, agrupadas por horario
        $ingresosPorHorarioIngresos = (clone $reservas)
            ->whereNotNull('hora_ingreso')
            ->select('id_horario', DB::raw('count(*) as total'))
            ->with('horario')
            ->groupBy('id_horario')
            ->get();

        $ingresosPorHorarioArr = $ingresosPorHorario->map(function($item) {
            return [
                'horario' => $item->horario ? $item->horario->horario : 'N/A',
                'total' => $item->total
            ];
        })->toArray();

        $ingresosPorHorarioIngresosArr = $ingresosPorHorarioIngresos->map(function($item) {
            return [
                'horario' => $item->horario ? $item->horario->horario : 'N/A',
                'total' => $item->total
            ];
        })->toArray();

        return [
            'total_activas' => $totalActivas,
            'ingresos_por_horario' => $ingresosPorHorario,
            'estados_reserva' => $estadosReserva,
            'qr_stats' => $qrStats,
            'ingresos_totales' => $ingresosTotales,
            'ingresos_por_horario_detalle' => $ingresosPorHorarioArr,
            'ingresos_por_horario_real' => $ingresosPorHorarioIngresosArr,
        ];
    }
}
