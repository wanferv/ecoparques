<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;


class RoleController extends Controller
{
    public function index(Request $request) { 

         // Si viene ?all=true devolvemos TODOS los roles
        if ($request->boolean('all')) {
            $roles = Role::with('permissions')->get();
            // Devolvemos un array plano
            return response()->json($roles);
        }

        $roles = Role::with('permissions')->paginate(5);

        return response()->json($roles);

    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|unique:roles']);
        $role = Role::create($data);
        if ($request->has('permissions')) {
            $role->syncPermissions($request->input('permissions'));
        }
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Role',
            'operation' => 'store',
            'action' => 'create',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'role_id' => $role->id, 'name' => $role->name ],
        ]);
        return response()->json($role->load('permissions'), 201);
    }

    // Mostrar un rol específico con permisos
    public function show($id)
    {
        return Role::with('permissions')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $role = Role::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
        ]);
        $role->update($data);
        if ($request->has('permissions')) {
            $role->syncPermissions($request->input('permissions'));
        }
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Role',
            'operation' => 'update',
            'action' => 'update',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'role_id' => $id, 'changes' => $data ],
        ]);
        return response()->json($role->load('permissions'));
    }

    public function destroy($id) {

       // log::info('Datos del id:', ['id' => $id]);

        $role = Role::findOrFail($id);
        $role->delete();
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Role',
            'operation' => 'destroy',
            'action' => 'delete',
            'user_id' => optional(request()->user())->id,
            'username' => optional(request()->user())->name,
            'client_ip' => request()->ip(),
            'route' => request()->path(),
            'method' => request()->method(),
            'success' => true,
            'changes' => [ 'role_id' => $id ],
        ]);
        return response()->json(null, 204);
    }
}
