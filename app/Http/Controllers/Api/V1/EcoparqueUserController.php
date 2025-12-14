<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EcoparqueUser;
use App\Models\User;
use App\Models\Ecoparque;
use Illuminate\Validation\Rule;
use App\Models\EcoparquePermission;
use Illuminate\Support\Facades\Log;

class EcoparqueUserController extends Controller
{
    public function index(Request $request)
    {
        // Log::channel('federation')->info('ENTRAMOS AQUI 111');
         $request->validate(['ecoparque_id' => 'sometimes|exists:eco_ecoparques,id']);

        $relations = EcoparqueUser::with(['user', 'ecoparque'])
            ->where('ecoparque_id', $request->ecoparque_id)
            ->get();

        return response()->json($relations->map(function ($rel) {
            return [
                'id' => $rel->id,
                'user_id' => $rel->user_id,
                'user_name' => $rel->user->name,
                'user_email' => $rel->user->email,
                'ecoparque_id' => $rel->ecoparque_id,
                'permissions' => $rel->permissions,
            ];
        }));
    }

   public function store(Request $request)
    {
        $request->validate([
            'user_id' => [
                'required',
                'exists:users,id',
                Rule::unique('ecoparque_user')->where(function ($query) use ($request) {
                    return $query->where('ecoparque_id', $request->ecoparque_id);
                })
            ],
            'ecoparque_id' => 'required|exists:eco_ecoparques,id', // <-- Corregido aquí
            'permissions' => 'nullable|array',
        ]);

        $relation = EcoparqueUser::create($request->all());

        return response()->json($relation->load('user', 'ecoparque'), 201);
    }

public function update(Request $request, string $ecoparque_id, EcoparqueUser $ecoparqueUser)
{
    // Ahora, $ecoparqueUser es una instancia del modelo.
    // Opcionalmente, puedes usar $ecoparque_id si necesitas validar algo.
    // La validación del permiso ya se realiza en la ruta.
    
    $request->validate([
        'permissions' => 'nullable|array',
    ]);

    try {
        $ecoparqueUser->update(['permissions' => $request->permissions]);

        return response()->json([
            'message' => 'Permisos actualizados correctamente.',
            'data' => $ecoparqueUser->load('user', 'ecoparque')
        ], 200);

    } catch (\Throwable $e) {
        return response()->json([
            'message' => 'Error al actualizar los permisos. Intente de nuevo más tarde.',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function destroy(EcoparqueUser $ecoparqueUser)
    {
        $ecoparqueUser->delete();
        return response()->json(null, 204);
    }

    public function allUsers()
    {
        return User::all(['id', 'name', 'email']);
    }

    public function allEcoparques()
    {
        return Ecoparque::all(['id', 'name']);
    }

    public function allEcoparquePermissions()
    {
        return EcoparquePermission::all(['name', 'description']);
    }
}