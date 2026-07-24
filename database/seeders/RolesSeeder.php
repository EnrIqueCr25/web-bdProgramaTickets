<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rol;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiar la tabla
        DB::table('roles')->truncate();

        // Insertar roles
        $roles = [
            ['nombre' => 'Alumno'],
            ['nombre' => 'Trabajador'],
            ['nombre' => 'Administrador'],
        ];

        foreach ($roles as $rol) {
            Rol::create($rol);
        }
    }
}
