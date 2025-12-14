<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class ReporteExport implements FromView
{
    protected $data;
    protected $tipo;
    protected $ecoparque_nombre;
    protected $fecha_inicio;
    protected $fecha_fin;
    protected $labels;
    protected $ecoparques;

    public function __construct($data, $tipo, $ecoparque_nombre = null, $fecha_inicio = null, $fecha_fin = null, $labels = [], $ecoparques = [])
    {
        $this->data = $data;
        $this->tipo = $tipo;
        $this->ecoparque_nombre = $ecoparque_nombre;
        $this->fecha_inicio = $fecha_inicio;
        $this->fecha_fin = $fecha_fin;
        $this->labels = $labels;
        $this->ecoparques = $ecoparques;
    }

    public function view(): View
    {
        return view('reportes.excel', [
            'data' => $this->data,
            'tipo' => $this->tipo,
            'ecoparque_nombre' => $this->ecoparque_nombre,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'labels' => $this->labels,
            'ecoparques' => $this->ecoparques,
        ]);
    }
}
