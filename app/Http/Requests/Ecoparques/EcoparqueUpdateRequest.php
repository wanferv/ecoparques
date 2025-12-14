<?php 
namespace App\Http\Requests\Ecoparques;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EcoparqueUpdateRequest extends FormRequest {
    public function authorize(){ return true; }


    public function rules(): array{

         $eco = $this->route('ecoparque'); // Ecoparque|int
        $id  = is_object($eco) ? $eco->id : (int)$eco;

        return [
            'name'  => [
                'required','string','max:255',
                Rule::unique('eco_ecoparques','name')->ignore($id),
            ],
            'slug'  => [
                'required','string','max:255',
                Rule::unique('eco_ecoparques','slug')->ignore($id),
            ],

            'descripcion'        => ['nullable','string'],
            'direccion'          => ['nullable','string','max:255'],
            'telefono'           => ['nullable','string','max:50'],
            'email_contacto'     => ['nullable','email','max:255'],
            'cupo_diario'        => ['nullable','integer','min:0'],
            'reserva_x_usuario'    => ['nullable','integer','min:0'],
            'habilita_pagos'     => ['required','in:0,1'],
            'activo'             => ['required','in:0,1'],

            'imagen_portada'        => ['nullable','image','max:4096'],
            'imagen_recomendacion'  => ['nullable','image','max:4096'],

            
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
           
        ];
    }

    public function messages(): array {
        return [
            'imagen_portada.image'       => 'La imagen de portada debe ser una imagen válida.',
            'imagen_recomendacion.image' => 'La imagen de recomendación debe ser una imagen válida.',
            'name.unique' => 'El nombre ya está registrado.',
            'slug.unique' => 'El slug ya está registrado.',
            'cupo_diario.required' => 'El cupo diario es obligatorio.',
            'reserva_x_usuario.required' => 'El numero de reservas por usuario es obligatorio.',
            'cupo_diario.min' => 'El cupo diario debe ser al menos 0.',
            'reserva_x_usuario.min' => 'El numero de reservas por usuario debe ser al menos 1.',
            'imagen_portada.max' => 'La imagen de portada no puede superar 2 MB.',
            'imagen_recomendacion.max' => 'La imagen de recomendación no puede superar 2 MB.',
            'telefono.max' => 'El teléfono no puede superar los 30 caracteres.',
            'email_contacto.max' => 'El email de contacto no puede superar los 50 caracteres.',
            'direccion.max' => 'La dirección no puede superar los 191 caracteres.',
            'lat.max' => 'La latitud no puede superar los 50 caracteres.',
            'lng.max' => 'La longitud no puede superar los 50 caracteres.', 
        ];
    }
}
