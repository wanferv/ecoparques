<?php

namespace App\Http\Requests\Ecoparques;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use App\Models\EcoparqueUser; // 💡 Importante: Asegúrate de importar esta clase

class DiasSinServicioStoreRequest extends FormRequest
{
    /**
     * Determina si el usuario está autorizado para hacer esta petición.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        // 1. Si el usuario es un super_admin, le damos acceso total.
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // 2. Encontrar el registro en la tabla intermedia 'EcoparqueUser'
        //    para el usuario actual y el ecoparque de la petición.
        $ecoparqueId = $this->input('ecoparque_id');
        $ecoparqueUser = EcoparqueUser::where('user_id', $user->id)
                                    ->where('ecoparque_id', $ecoparqueId)
                                    ->first();

        if (!$ecoparqueUser) {
            return false; // No hay relación, no hay permiso.
        }

        // 3. Verificar si el permiso 'dias_sin_servicio' está en el array de permisos.
        $permissions = $ecoparqueUser->permissions;
        return is_array($permissions) && in_array('dias_sin_servicio', $permissions);
    }

    /**
     * Reglas de validación.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'ecoparque_id' => ['required', 'exists:eco_ecoparques,id'],
            'fecha'        => ['required', 'date_format:Y-m-d'],
            'id_horario'   => ['nullable', 'exists:eco_horarios_ingreso,id'],
        ];
    }
}