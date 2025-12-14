<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{
    public function index($roleId) {
        $role = Role::findOrFail($roleId);
        return $role->permissions;
    }

    public function assign($roleId, \Illuminate\Http\Request $request) {
        $role = Role::findOrFail($roleId);
        $perms = $request->input('permissions', []); // array de nombres o IDs
        $role->syncPermissions($perms);
        return $role->permissions;
    }

    public function remove($roleId, $permissionId) {
        $role = Role::findOrFail($roleId);
        $perm = Permission::findOrFail($permissionId);
        $role->revokePermissionTo($perm);
        return response()->json(['message' => 'Permission removed.']);
    }
}
