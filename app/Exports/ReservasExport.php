<?php

namespace App\Exports;

use App\Models\EcoReserva;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;

class ReservasExport implements FromCollection, WithHeadings, WithMapping
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = EcoReserva::with(['ecoparque','persona','horario','estadoReserva']);

        if ($this->request->filled('buscar')) {
            $busqueda = $this->request->input('buscar');
            $query->where(function($q) use ($busqueda) {
                $q->where('codigo_unico_reserva','like',"%$busqueda%")
                                    ->orWhere('codigo_grupo_reserva','like',"%$busqueda%")
                  ->orWhereHas('persona', function($q) use ($busqueda) {
                      $q->where('nombre','like',"%$busqueda%")
                        ->orWhere('numero_identificacion','like',"%$busqueda%");
                  });
            });
        }

        if ($this->request->filled('id_ecoparque')) {
            $query->where('id_ecoparque',$this->request->id_ecoparque);
        }

        // Filtrar por estados (array de ids) enviados como estados[]
        if ($this->request->has('estados')) {
            $estados = $this->request->input('estados');
            if (is_array($estados) && count($estados) > 0) {
                $query->whereIn('id_estado_reserva', $estados);
            } elseif (is_string($estados) && $estados !== '') {
                // fallback: cadena separada por comas
                $parts = array_filter(array_map('trim', explode(',', $estados)));
                if (count($parts) > 0) {
                    $query->whereIn('id_estado_reserva', $parts);
                }
            }
        }

        // Filtrar por rango de fecha
        if ($this->request->filled('fecha_inicio')) {
            $fechaInicio = $this->request->input('fecha_inicio');
            $query->where('fecha', '>=', $fechaInicio);
        }
        if ($this->request->filled('fecha_fin')) {
            $fechaFin = $this->request->input('fecha_fin');
            $query->where('fecha', '<=', $fechaFin);
        }

        // Filtrar por id de horario
        if ($this->request->filled('horario')) {
            $horario = $this->request->input('horario');
            $query->where('id_horario', $horario);
        }

        // Filtrar por codigo_grupo_reserva explícito
        if ($this->request->filled('codigo_grupo_reserva')) {
            $codigoGrupo = $this->request->input('codigo_grupo_reserva');
            $query->where('codigo_grupo_reserva', 'like', "%$codigoGrupo%");
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Código Reserva',
            'Código Grupo Reserva',
            'Ecoparque',
            'Persona',
            'Fecha',
            'Horario',
            'Cupos',
            'Estado',
            'Fecha Creación',
        ];
    }

    public function map($reserva): array
    {
        return [
            $reserva->codigo_unico_reserva,
            $reserva->codigo_grupo_reserva ?? '',
            $reserva->ecoparque->name ?? 'N/A',
            $reserva->persona->nombre ?? 'N/A',
            $reserva->fecha,
            $reserva->horario->horario ?? 'N/A',
            $reserva->cupos,
            $reserva->estadoReserva->nombre ?? 'N/A',
            $reserva->created_at,
        ];
    }
}
