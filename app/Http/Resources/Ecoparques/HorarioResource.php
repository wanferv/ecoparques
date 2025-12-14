<?php

namespace App\Http\Resources\Ecoparques;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HorarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'horario' => $this->horario,
            'aforo'   => (int) $this->aforo,
            'activo'  => (bool) $this->activo,
        ];
    }
}
