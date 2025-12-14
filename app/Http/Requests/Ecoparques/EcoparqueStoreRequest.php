<?php 

namespace App\Http\Requests\Ecoparques;


use Illuminate\Foundation\Http\FormRequest;

class EcoparqueStoreRequest extends FormRequest {
    public function authorize(){ return true; }
    public function rules(){
        return [
            'name'=>'required|string|max:191|unique:eco_ecoparques,name',
            'slug'=>'required|string|max:191|unique:eco_ecoparques,slug',
            'descripcion'=>'nullable|string',
            'direccion'=>'nullable|string|max:191',
            'telefono'=>'nullable|string|max:30',
            'email_contacto'=>'nullable|email|max:50',
            'habilita_pagos'=>'required|in:0,1',

            'imagen_portada'      => 'nullable|image|max:4096',          
            'imagen_recomendacion'=> 'nullable|image|max:4096', 

            'cupo_diario'=>'required|integer|min:0',
            'reserva_x_usuario'=>'required|integer|min:0',
            
            'activo'=>'required|in:0,1',
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
        ];
    }


    public function messages(): array {
        return [
            'imagen_portada.image'       => 'La imagen de portada debe ser una imagen válida.',
            'imagen_portada.max'         => 'La imagen de portada no puede superar 2 MB.',
            'imagen_recomendacion.image' => 'La imagen de recomendación debe ser una imagen válida.',
            'imagen_recomendacion.max'   => 'La imagen de recomendación no puede superar 2 MB.',
            'name.unique' => 'El nombre ya está registrado.',
            'slug.unique' => 'El slug ya está registrado.',
        ];
    }
}
