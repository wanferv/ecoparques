<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EcoparquePermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'gestionar_horarios_eco' => 'Permite gestionar los horarios del ecoparque.',
            'gestionar_aforo_eco' => 'Permite gestionar el aforo y las reservas del ecoparque.',
            'ver_reportes_eco' => 'Permite ver los reportes e indicadores del ecoparque.',
            'gestionar_apps_eco' => 'Permite gestionar las aplicaciones del ecoparque.',
        ];

        foreach ($permissions as $name => $description) {
            DB::table('ecoparque_permissions')->updateOrInsert(
                ['name' => $name],
                ['description' => $description, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }
}