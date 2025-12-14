<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * @OA\Schema(
 *     schema="User",
 *     type="object",
 *     title="Usuario",
 *     required={"id", "name", "email"},
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Juan Pérez"),
 *     @OA\Property(property="email", type="string", format="email", example="juan@example.com"),
 *     @OA\Property(property="estado", type="string", example="activo"),
 *     @OA\Property(property="avatar", type="string", nullable=true, example="avatars/user1.jpg"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time"),
 *     @OA\Property(property="roles", type="array", @OA\Items(type="string"), example={"admin", "editor"}),
 *     @OA\Property(property="permissions", type="array", @OA\Items(type="string"), example={"users.view", "users.create"})
 * )
 */
class UserController extends Controller
{
    /**
     * @OA\Get(
     *     path="/users",
     *     tags={"Usuarios"},
     *     summary="Listar usuarios",
     *     description="Obtiene lista paginada de usuarios con sus roles y permisos",
     *     security={{"sanctum": {}}},
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Término de búsqueda (nombre o email)",
     *         required=false,
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Número de página",
     *         required=false,
     *         @OA\Schema(type="integer", default=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Lista de usuarios obtenida exitosamente",
     *         @OA\JsonContent(
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/User")),
     *             @OA\Property(property="links", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     ),
     *     @OA\Response(response=401, description="No autenticado"),
     *     @OA\Response(response=403, description="No autorizado")
     * )
     */
    public function index(Request $request)
    {
         $user = Auth::user();
        // Cambia el permiso aquí si quieres otro control
        /* if (!$user->can('gestionar usuarios')) {
           // return response()->json(['message' => 'No autorizado2'], 403);
        } */
        /* $usuarios = User::with('roles', 'permissions')->paginate(5);

        // Añade roles/permisos como array de strings
        $usuarios->getCollection()->transform(function ($usuario) {
            $usuario->roles = $usuario->getRoleNames();
            $usuario->permissions = $usuario->getPermissionNames();
            return $usuario;
        });

        return $usuarios; */

            $query = User::with('roles', 'permissions');
            // Si viene un término de búsqueda, filtramos
            if ($search = $request->input('search')) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Paginamos 5 por página
            $usuarios = $query->paginate(5);

            // Convertimos roles y permisos a arrays de strings
            $usuarios->getCollection()->transform(function ($usuario) {
                $usuario->roles       = $usuario->getRoleNames();
                $usuario->permissions = $usuario->getPermissionNames();
                return $usuario;
            });

            // Retorna la paginación (JSON con data, links, meta, from, to, total, etc.)
            return $usuarios;

    }

    // Mostrar usuario
    public function show($id)
    {
       $user = User::with('roles','permissions')->findOrFail($id);

       $user->roles       = $user->getRoleNames()->toArray();       // ['admin','editor',…]
       $user->permissions = $user->getPermissionNames()->toArray(); // ['crear','editar',…]

        return response()->json($user);


    }

    // Crear usuario
    public function store(Request $request)
    {
    $data = $request->validate([
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8'],
            'employee_id' => ['nullable'],
            'employee_type' => ['nullable'],
            'organization' => ['nullable'],
            'estado' => ['required', Rule::in(['activo', 'inactivo'])],
            'roles' => ['required', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        $user->assignRole($data['roles']);
        if ($request->has('permissions')) {
            $user->syncPermissions($request->input('permissions'));
        }
        $user->roles = $user->getRoleNames();
        $user->permissions = $user->getPermissionNames();
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'User',
            'operation' => 'store',
            'action' => 'create',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'user_id' => $user->id, 'name' => $user->name, 'email' => $user->email ],
        ]);
        return response()->json($user, 201);
    }

    // Actualizar usuario
    public function update(Request $request, $id)
    {
    $user = User::findOrFail($id);
    $data = $request->validate([
            'name' => ['sometimes'],
            'email' => ['sometimes', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['sometimes', 'min:8'],
            'employee_id' => ['nullable'],
            'employee_type' => ['nullable'],
            'organization' => ['nullable'],
            'estado' => ['sometimes', Rule::in(['activo', 'inactivo'])],
            'roles' => ['sometimes', 'array'],
            'roles.*' => ['string', 'exists:roles,name'],
            'permissions' => 'sometimes|array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        // Actualizar campos
        if (isset($data['name']))    $user->name   = $data['name'];
        if (isset($data['email']))   $user->email  = $data['email'];
        if (!empty($data['password'])) {
            $user->password = bcrypt($data['password']);
        }
        if (isset($data['estado']))  $user->estado = $data['estado'];
        $user->save();
        if (isset($data['roles'])) {
            $user->syncRoles($data['roles']);
        }
        if (isset($data['permissions'])) {
            $user->syncPermissions($data['permissions']);
        }
        $user->load('roles','permissions');
        $user->roles       = $user->getRoleNames()->toArray();
        $user->permissions = $user->getPermissionNames()->toArray();
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'User',
            'operation' => 'update',
            'action' => 'update',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'user_id' => $id, 'changes' => $data ],
        ]);
        return response()->json($user);
    }

    // Eliminar usuario
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'User',
            'operation' => 'destroy',
            'action' => 'delete',
            'user_id' => optional(request()->user())->id,
            'username' => optional(request()->user())->name,
            'client_ip' => request()->ip(),
            'route' => request()->path(),
            'method' => request()->method(),
            'success' => true,
            'changes' => [ 'user_id' => $id ],
        ]);
        return response()->json(null, 204);
    }
}
