<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndUsersSeeder extends Seeder
{
    public function run()
    {
        // 0. Limpia todas las tablas relacionadas
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('model_has_roles')->truncate();
        DB::table('model_has_permissions')->truncate();
        DB::table('role_has_permissions')->truncate();
        Role::truncate();
        Permission::truncate();
        User::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Permisos
        $permisos = [
            'ver dashboard',
            'gestionar usuarios',
            'gestionar reservas',
            'ver reportes',
            'editar configuracion',
        ];
        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'sanctum'
            ]);
        }

        // 2. Roles
        $roles = [
            'admin',
            'usuario_institucional',
            'usuario_externo',
        ];
        foreach ($roles as $roleName) {
            Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'sanctum'
            ]);
        }

        // 3. Asignar permisos a roles (SOLO sanctum)
        $adminRole = Role::where('name', 'admin')->where('guard_name', 'sanctum')->first();
        $adminRole->syncPermissions($permisos);

        $institucionalRole = Role::where('name', 'usuario_institucional')->where('guard_name', 'sanctum')->first();
        $institucionalRole->syncPermissions([
            'ver dashboard',
            'gestionar reservas',
            'ver reportes',
        ]);

        $externoRole = Role::where('name', 'usuario_externo')->where('guard_name', 'sanctum')->first();
        $externoRole->syncPermissions([
            'ver dashboard',
            'gestionar reservas',
        ]);

        // 4. Usuarios demo (todos clave 12345678)
        $admin = User::create([
            'name' => 'Administrador General',
            'email' => 'admin@ecoparques.local',
            'password' => bcrypt('12345678'),
            'estado' => 'activo',
            'bloqueado' => false,
            'intentos_fallidos' => 0,
            'federado_ldap' => false,
        ]);
        $admin->assignRole('admin'); // Rol admin (SOLO sanctum)

        $externo = User::create([
            'name' => 'Usuario Externo',
            'email' => 'externo@ecoparques.local',
            'password' => bcrypt('12345678'),
            'estado' => 'activo',
            'bloqueado' => false,
            'intentos_fallidos' => 0,
            'federado_ldap' => false,
        ]);
        $externo->assignRole('usuario_externo');

        $institucional = User::create([
            'name' => 'Institucional Demo',
            'email' => 'institucional@ecoparques.local',
            'password' => bcrypt('12345678'),
            'employee_id' => '12345678',
            'employee_type' => 'Contratista',
            'organization' => 'DATIC',
            'estado' => 'activo',
            'bloqueado' => false,
            'intentos_fallidos' => 0,
            'federado_ldap' => true,
        ]);
        $institucional->assignRole('usuario_institucional');
    }
}
