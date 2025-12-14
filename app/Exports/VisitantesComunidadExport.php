<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class VisitantesComunidadExport implements FromView
{
    protected $data;
    protected $ecoparque_nombre;
    protected $fecha_inicio;
    protected $fecha_fin;

    public function __construct($data, $ecoparque_nombre = null, $fecha_inicio = null, $fecha_fin = null)
    {
        $this->data = $data;
        $this->ecoparque_nombre = $ecoparque_nombre;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
    }

    public function view(): View
    {
        return view('reportes.visitantes_comunidad_excel', [
            'data' => $this->data,
            'ecoparque_nombre' => $this->ecoparque_nombre,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
        ]);
    }
}
