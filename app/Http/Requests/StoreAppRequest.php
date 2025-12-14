<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('apps.create'); }
    public function rules(): array {
        return [
            'nombre' => ['required','string','max:150'],
            'url_base' => ['required','url','max:255'],
            'tipo_protocolo' => ['required','in:SAML,OIDC,CAS,Custom'],
            'entity_id' => ['nullable','string','max:255'],
            'client_id' => ['nullable','string','max:255'],
            'client_secret' => ['nullable','string','max:5000'],
            'metadata_url' => ['nullable','url','max:255'],
            'icono' => ['nullable','string','max:255'],
            'claims_static' => ['nullable','json'],
            'orden_menu' => ['nullable','integer'],
            'visible' => ['boolean'],
        ];
    }
}
