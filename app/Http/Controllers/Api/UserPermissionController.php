<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Permission;

class UserPermissionController extends Controller
{
    public function index($userId) {
        $user = User::findOrFail($userId);
        return $user->permissions;
    }

    public function assign($userId, \Illuminate\Http\Request $request) {
        $user = User::findOrFail($userId);
        $perms = $request->input('permissions', []); // array de nombres o IDs
        $user->syncPermissions($perms);
        return $user->permissions;
    }

    public function remove($userId, $permissionId) {
        $user = User::findOrFail($userId);
        $perm = Permission::findOrFail($permissionId);
        $user->revokePermissionTo($perm);
        return response()->json(['message' => 'Permission removed.']);
    }
}
