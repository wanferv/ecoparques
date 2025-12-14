<?php

namespace App\Http\Resources\Ecoparques;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *     schema="Ecoparque",
 *     type="object",
 *     title="Ecoparque",
 *     required={"id", "name", "slug"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Ecoparque Bataclán"),
 *     @OA\Property(property="slug", type="string", example="bataclan"),
 *     @OA\Property(property="descripcion", type="string"),
 *     @OA\Property(property="direccion", type="string", example="Cra 2 Oeste #8-25"),
 *     @OA\Property(property="telefono", type="string", example="3161234567"),
 *     @OA\Property(property="email_contacto", type="string", format="email"),
 *     @OA\Property(property="cupos", type="object",
 *         @OA\Property(property="diario", type="integer", example=500),
 *         @OA\Property(property="por_franja", type="integer", example=50)
 *     ),
 *     @OA\Property(property="habilita_pagos", type="boolean", example=false),
 *     @OA\Property(property="activo", type="boolean", example=true),
 *     @OA\Property(property="latitude", type="number", format="float", example=3.421),
 *     @OA\Property(property="longitude", type="number", format="float", example=-76.522),
 *     @OA\Property(property="links", type="object",
 *         @OA\Property(property="self", type="string", example="/api/v1/ecoparques/1"),
 *         @OA\Property(property="horarios", type="string", example="/api/v1/ecoparques/1/horarios"),
 *         @OA\Property(property="reservas", type="string", example="/api/v1/ecoparques/reservas?ecoparque_id=1")
 *     )
 * )
 */
class EcoparqueResource extends JsonResource
{
    public static $wrap = 'data';
    
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'name'           => $this->name,
            'slug'           => $this->slug,
            'descripcion'    => $this->descripcion,
            'direccion'      => $this->direccion,
            'telefono'       => $this->telefono,
            'email_contacto' => $this->email_contacto,
            'imagenes' => [
                'portada'       => $this->imagen_portada ? asset('storage/'.$this->imagen_portada) : null,
                'recomendacion' => $this->imagen_recomendacion ? asset('storage/'.$this->imagen_recomendacion) : null,
            ],
            'cupos' => [
                'diario'     => (int) $this->cupo_diario,
                'por_franja' => (int) $this->reserva_x_usuario,
            ],
            'habilita_pagos' => (bool) $this->habilita_pagos,
            'activo'         => (bool) $this->activo,
            'horarios'       => HorarioResource::collection($this->whenLoaded('horarios')),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'created_at'     => $this->created_at?->toDateTimeString(),
            'updated_at'     => $this->updated_at?->toDateTimeString(),
            
            // HATEOAS - Hypermedia links
            'links' => [
                'self' => url("/api/v1/ecoparques/{$this->id}"),
                'horarios' => url("/api/v1/ecoparques/{$this->id}/horarios"),
                'reservas' => url("/api/v1/ecoparques/reservas?ecoparque_id={$this->id}"),
                'disponibilidad' => url("/api/v1/opendata/horarios-aforo-disponibles?ecoparque_id={$this->id}"),
            ],
        ];
    }
}
