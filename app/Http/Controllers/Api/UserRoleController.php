<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;

// Controlador para gestionar los roles de los usuarios vía API
class UserRoleController extends Controller
{
    /**
     * Muestra los roles asignados a un usuario específico.
     * @param int $userId ID del usuario
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function index($userId) {
        $user = User::findOrFail($userId); // Busca el usuario por ID, lanza excepción si no existe
        return $user->roles; // Retorna los roles asociados al usuario
    }

    /**
     * Asigna una lista de roles a un usuario, reemplazando los existentes.
     * @param int $userId ID del usuario
     * @param \Illuminate\Http\Request $request Petición HTTP con los roles a asignar
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function assign($userId, \Illuminate\Http\Request $request) {
        $user = User::findOrFail($userId); // Busca el usuario por ID
        $roles = $request->input('roles', []); // Obtiene el array de roles desde la petición
        $user->syncRoles($roles); // Sincroniza los roles del usuario (agrega y elimina según el array)
        return $user->roles; // Retorna los roles actuales del usuario
    }

    /**
     * Elimina un rol específico de un usuario.
     * @param int $userId ID del usuario
     * @param int $roleId ID del rol a eliminar
     * @return \Illuminate\Http\JsonResponse
     */
    public function remove($userId, $roleId) {
        $user = User::findOrFail($userId); // Busca el usuario por ID
        $role = Role::findOrFail($roleId); // Busca el rol por ID
        $user->removeRole($role); // Elimina el rol del usuario
        return response()->json(['message' => 'Role removed.']); // Retorna mensaje de éxito
    }
    
}
