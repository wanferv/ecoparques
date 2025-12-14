<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    public function index(Request $request) { 

         // Si se pasa ?all=true devolvemos *todos* los permisos
        if ($request->boolean('all')) {
            // Precargamos roles por si los necesitas también
            $permisos = Permission::with('roles')->get();
            return response()->json($permisos);
        }

        $permisos = Permission::with('roles')->paginate(5);
        return response()->json($permisos);
    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|unique:permissions']);
        $perm = Permission::create($data);
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Permission',
            'operation' => 'store',
            'action' => 'create',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'permission_id' => $perm->id, 'name' => $perm->name ],
        ]);
        return response()->json($perm, 201);
    }

    public function show($id) { return Permission::findOrFail($id); }

    public function update(Request $request, $id) {
        $perm = Permission::findOrFail($id);
        $data = $request->validate(['name' => 'required|unique:permissions,name,'.$id]);
        $perm->update($data);
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Permission',
            'operation' => 'update',
            'action' => 'update',
            'user_id' => optional($request->user())->id,
            'username' => optional($request->user())->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [ 'permission_id' => $id, 'changes' => $data ],
        ]);
        return response()->json($perm);
    }

    public function destroy($id) {
        $perm = Permission::findOrFail($id);
        $perm->delete();
        \App\Models\AuditLog::create([
            'correlation_id' => (string) Str::uuid(),
            'channel' => 'admin',
            'service' => 'Permission',
            'operation' => 'destroy',
            'action' => 'delete',
            'user_id' => optional(request()->user())->id,
            'username' => optional(request()->user())->name,
            'client_ip' => request()->ip(),
            'route' => request()->path(),
            'method' => request()->method(),
            'success' => true,
            'changes' => [ 'permission_id' => $id ],
        ]);
        return response()->json(null, 204);
    }
}
