<?php

namespace App\Exports;

use App\Models\EcoPersona;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\WithMapping; // 💡 Agrega esta importación

class PersonasExport implements FromCollection, WithHeadings, WithMapping // 💡 Implementa WithMapping
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = EcoPersona::with([
            'genero',
            'tipoIdentificacion',
            'paisResidencia',
            'ciudadResidencia',
            'ocupacion'
        ]);

        if ($this->request->has('buscar')) {
            $busqueda = $this->request->input('buscar');
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'like', "%{$busqueda}%")
                  ->orWhere('numero_identificacion', 'like', "%{$busqueda}%")
                  ->orWhere('email', 'like', "%{$busqueda}%")
                  ->orWhere('numero_contacto', 'like', "%{$busqueda}%");
            });
        }
        
        // 💡 Aplica los filtros adicionales aquí si los necesitas
        if ($this->request->has('genero')) {
            $query->where('genero_id', $this->request->input('genero'));
        }
        if ($this->request->has('pais')) {
            $query->where('pais_residencia_id', $this->request->input('pais'));
        }
        if ($this->request->has('ciudad')) {
            $query->where('id_ciudad_reside', $this->request->input('ciudad'));
        }
        if ($this->request->has('ocupacion')) {
            $query->where('ocupacion_id', $this->request->input('ocupacion'));
        }
        
        return $query->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Tipo de Identificación',
            'Número de Identificación',
            'Fecha de Nacimiento',
            'Género', // 💡 Títulos más descriptivos
            'País de Residencia',
            'Ciudad de Residencia',
            'Comuna',
            'Barrio',
            'Número de Contacto',
            'Email',
            'Ocupación',
            'Fecha Creación',
            'Fecha Actualización'
        ];
    }

    /**
     * 💡 Mapea los datos antes de exportarlos.
     * @param mixed $persona
     * @return array
     */
    public function map($persona): array
    {
        return [
            $persona->id,
            $persona->nombre,
            $persona->tipoIdentificacion->nombre ?? 'N/A', // 💡 Usa la relación
            $persona->numero_identificacion,
            $persona->fecha_nacimiento,
            $persona->genero->nombre ?? 'N/A', // 💡 Usa la relación
            $persona->paisResidencia->nombre ?? 'N/A', // 💡 Usa la relación
            $persona->ciudadResidencia->nombre_ciudad ?? 'N/A', // 💡 Usa la relación
            $persona->comuna->nombre ?? 'N/A', // 💡 Usa la relación
            $persona->barrio->nombre ?? 'N/A', // 💡 Usa la relación
            $persona->numero_contacto,
            $persona->email,
            $persona->ocupacion->nombre ?? 'N/A', // 💡 Usa la relación
            $persona->created_at,
            $persona->updated_at,
        ];
    }
}