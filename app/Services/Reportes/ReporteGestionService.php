<?php

namespace App\Services\Reportes;

use App\Models\EcoReserva;
use App\Models\Ecoparque;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class ReporteGestionService
{

    /**
     * Comparativo de ingresos: personas que asistieron (hora_ingreso no null) por ecoparque y mes.
     */
    public function comparativoIngresos($desde = null, $hasta = null)
    {
        $anio = null;
        if ($desde) {
            $anio = date('Y', strtotime($desde));
        } elseif ($hasta) {
            $anio = date('Y', strtotime($hasta));
        } else {
            $anio = date('Y');
        }
        $meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        $result = EcoReserva::select(
                'id_ecoparque',
                DB::raw('MONTH(fecha) as mes'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('fecha', $anio)
            ->whereNotNull('hora_ingreso')
            ->groupBy('id_ecoparque', DB::raw('MONTH(fecha)'))
            ->with('ecoparque')
            ->get();
        $ecoparques = [];
        foreach ($result as $row) {
            $nombre = $row->ecoparque ? $row->ecoparque->name : 'Sin nombre';
            $ecoparques[$row->id_ecoparque] = $nombre;
        }
        $series = [];
        $colorList = ['#206bc4','#28a745','#ffc107','#dc3545','#6f42c1','#20c997','#fd7e14'];
        $i = 0;
        foreach ($ecoparques as $id => $nombre) {
            $series[$id] = [
                'label' => $nombre,
                'data' => array_fill(0, 12, 0),
                'borderColor' => $colorList[$i % count($colorList)],
                'backgroundColor' => $colorList[$i % count($colorList)],
                'fill' => false
            ];
            $i++;
        }
        foreach ($result as $row) {
            $idx = ((int)$row->mes) - 1;
            if (isset($series[$row->id_ecoparque])) {
                $series[$row->id_ecoparque]['data'][$idx] = (int)$row->total;
            }
        }
        $tabla = [];
        foreach ($series as $serie) {
            $row = ['Ecoparque' => $serie['label']];
            $total = 0;
            foreach ($meses as $i => $mes) {
                $valor = $serie['data'][$i] ?? 0;
                $row[$mes] = $valor;
                $total += $valor;
            }
            $row['Total'] = $total;
            $tabla[] = $row;
        }
        return [
            'labels' => $meses,
            'datasets' => array_values($series),
            'ecoparques' => array_map(function($s) { return $s['label']; }, array_values($series)),
            'tabla' => $tabla
        ];
    }
    /**
     * Histórico de ocupación: series de tiempo mes a mes, temporadas altas.
     */
    public function historicoOcupacion($desde = null, $hasta = null)
    {
        $query = EcoReserva::select(
            DB::raw('DATE_FORMAT(fecha, "%Y-%m") as mes'),
            DB::raw('COUNT(*) as total_reservas')
        )
        ->groupBy('mes')
        ->orderBy('mes');
        if ($desde) $query->where('fecha', '>=', $desde);
        if ($hasta) $query->where('fecha', '<=', $hasta);
        return $query->get();
    }

    /**
     * Obtener estadísticas de visitas por país para un año específico
     */
    public function visitasPorPais($anio = null)
    {
        if (!$anio) {
            $anio = date('Y');
        }
        // Query único: contar visitas por ecoparque y por país
        $rows = DB::table('eco_reservas')
            ->join('eco_personas', 'eco_reservas.id_persona', '=', 'eco_personas.id')
            ->join('eco_paises', 'eco_personas.pais_residencia_id', '=', 'eco_paises.id')
            ->select('eco_reservas.id_ecoparque as id_ecoparque', 'eco_paises.id as pais_id', 'eco_paises.nombre as pais', DB::raw('count(*) as total_visitas'))
            ->whereYear('eco_reservas.fecha', $anio)
            ->whereNotNull('eco_reservas.hora_ingreso')
            ->groupBy('eco_reservas.id_ecoparque', 'eco_paises.id', 'eco_paises.nombre')
            ->orderByDesc('total_visitas')
            ->get();

        // Totales generales por país
        $general = $rows->groupBy('pais')->map(function($grp) {
            return $grp->sum('total_visitas');
        });

        $general_total = $general->sum();

        $general_labels = $general->keys()->toArray();
        $general_data = $general->values()->toArray();

        $general_tabla = [];
        foreach ($general as $pais => $total_visitas) {
            $general_tabla[] = [
                'pais' => $pais,
                'total_visitas' => $total_visitas,
                'porcentaje' => $general_total > 0 ? ($total_visitas / $general_total) : 0
            ];
        }

        // Por ecoparque: construir estructura por cada ecoparque
        $porEcoparque = [];
        // Agrupar filas por ecoparque
        $byEcoparque = $rows->groupBy('id_ecoparque');
        foreach ($byEcoparque as $id_ecoparque => $grp) {
            $labels = $grp->pluck('pais')->unique()->values()->toArray();
            $data = [];
            foreach ($labels as $pais) {
                $data[] = $grp->where('pais', $pais)->sum('total_visitas');
            }
            $tabla = [];
            $totalE = array_sum($data);
            foreach ($labels as $idx => $pais) {
                $tabla[] = [
                    'pais' => $pais,
                    'total_visitas' => $data[$idx],
                    'porcentaje' => $totalE > 0 ? ($data[$idx] / $totalE) : 0
                ];
            }
            // Resolver nombre del ecoparque (si existe)
            $eco = Ecoparque::find($id_ecoparque);
            $porEcoparque[$id_ecoparque] = [
                'ecoparque_id' => $id_ecoparque,
                'ecoparque_nombre' => $eco ? $eco->name : ('Ecoparque '.$id_ecoparque),
                'labels' => $labels,
                'datasets' => [[ 'data' => $data ]],
                'tabla' => $tabla
            ];
        }

        return [
            'general' => [
                'labels' => $general_labels,
                'datasets' => [[ 'data' => $general_data ]],
                'tabla' => $general_tabla
            ],
            'por_ecoparque' => $porEcoparque
        ];
    }

    /**
     * Obtener ingresos/asistencias agrupadas por ecoparque y por horario
     * Parámetros: fecha_inicio, fecha_fin (opcional). Si no se pasan, se usa el año actual.
     */
    public function asistenciasPorEcoparqueYHorario($fecha_inicio = null, $fecha_fin = null)
    {
        // Si no hay rango, usar el año actual completo
        if (!$fecha_inicio && !$fecha_fin) {
            $anio = date('Y');
            $fecha_inicio = $anio . '-01-01';
            $fecha_fin = $anio . '-12-31';
        }

        $query = DB::table('eco_reservas as r')
            ->join('eco_ecoparques as e', 'r.id_ecoparque', '=', 'e.id')
            ->leftJoin('eco_horarios_ingreso as h', 'r.id_horario', '=', 'h.id')
            ->whereNotNull('r.hora_ingreso')
            ->whereBetween('r.fecha', [$fecha_inicio, $fecha_fin])
            ->select('r.id_ecoparque', 'e.name as ecoparque_nombre', 'r.id_horario', 'h.horario as horario', DB::raw('count(*) as total'))
            ->groupBy('r.id_ecoparque', 'e.name', 'r.id_horario', 'h.horario')
            ->orderBy('r.id_ecoparque')
            ->get();

        // Agrupar por ecoparque
        $byEcoparque = $query->groupBy('id_ecoparque');
        $result = [];
        foreach ($byEcoparque as $id => $rows) {
            $ecoparqueNombre = $rows->first()->ecoparque_nombre ?? ('Ecoparque '.$id);
            $horarios = [];
            foreach ($rows as $r) {
                $horarios[] = [
                    'id_horario' => $r->id_horario,
                    'horario' => $r->horario ?? 'N/A',
                    'total' => (int)$r->total
                ];
            }
            $result[$id] = [
                'ecoparque_id' => $id,
                'ecoparque_nombre' => $ecoparqueNombre,
                'horarios' => $horarios,
                'total' => array_sum(array_map(fn($h) => $h['total'], $horarios))
            ];
        }

        // También un resumen global por horario (suma en todos los ecoparques)
        $globalByHorario = $query->groupBy('horario')->map(function($grp) {
            return $grp->sum('total');
        })->filter()->toArray();

        return [
            'rango' => ['inicio' => $fecha_inicio, 'fin' => $fecha_fin],
            'por_ecoparque' => $result,
            'global_por_horario' => $globalByHorario
        ];
    }

    /**
     * Comparativo entre ecoparques: ranking de asistencia y utilización.
     */
    public function comparativoEcoparques($desde = null, $hasta = null)
    {
        // Determinar año
        $anio = null;
        if ($desde) {
            $anio = date('Y', strtotime($desde));
        } elseif ($hasta) {
            $anio = date('Y', strtotime($hasta));
        } else {
            $anio = date('Y');
        }
        // Meses del año
        $meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
        // Traer reservas agrupadas por ecoparque y mes
        $result = EcoReserva::select(
                'id_ecoparque',
                DB::raw('MONTH(fecha) as mes'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('fecha', $anio)
            ->groupBy('id_ecoparque', DB::raw('MONTH(fecha)'))
            ->with('ecoparque')
            ->get();

        // Obtener todos los ecoparques involucrados
        $ecoparques = [];
        foreach ($result as $row) {
            $nombre = $row->ecoparque ? $row->ecoparque->name : 'Sin nombre';
            $ecoparques[$row->id_ecoparque] = $nombre;
        }

        // Inicializar estructura: para cada ecoparque, 12 meses en 0
        $series = [];
        $colorList = ['#206bc4','#28a745','#ffc107','#dc3545','#6f42c1','#20c997','#fd7e14'];
        $i = 0;
        foreach ($ecoparques as $id => $nombre) {
            $series[$id] = [
                'label' => $nombre,
                'data' => array_fill(0, 12, 0),
                'borderColor' => $colorList[$i % count($colorList)],
                'backgroundColor' => $colorList[$i % count($colorList)],
                'fill' => false
            ];
            $i++;
        }
        // Llenar datos
        foreach ($result as $row) {
            $idx = ((int)$row->mes) - 1;
            if (isset($series[$row->id_ecoparque])) {
                $series[$row->id_ecoparque]['data'][$idx] = (int)$row->total;
            }
        }
        // Armar tabla resumen: filas = ecoparques, columnas = meses + Total
        $tabla = [];
        foreach ($series as $serie) {
            $row = ['Ecoparque' => $serie['label']];
            $total = 0;
            foreach ($meses as $i => $mes) {
                $valor = $serie['data'][$i] ?? 0;
                $row[$mes] = $valor;
                $total += $valor;
            }
            $row['Total'] = $total;
            $tabla[] = $row;
        }
        // Armar respuesta
        return [
            'labels' => $meses,
            'datasets' => array_values($series),
            'ecoparques' => array_map(function($s) { return $s['label']; }, array_values($series)),
            'tabla' => $tabla
        ];
    }

    // Solo histórico y comparativo
}
