<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Rol;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener roles
        $rolAlumno = Rol::where('nombre', 'Alumno')->first();
        $rolTrabajador = Rol::where('nombre', 'Trabajador')->first();
        $rolAdmin = Rol::where('nombre', 'Administrador')->first();

        // Crear usuario Administrador
        User::updateOrCreate(
            ['email' => 'admin@ucv.edu.pe'],
            [
                'name' => 'Administrador',
                'nombre' => 'Administrador',
                'apellido' => 'Sistema',
                'correo' => 'admin@ucv.edu.pe',
                'email' => 'admin@ucv.edu.pe',
                'password' => Hash::make('password'),
                'rol_id' => $rolAdmin->id_rol,
            ]
        );

        // Crear usuario Trabajador
        User::updateOrCreate(
            ['email' => 'trabajador@ucv.edu.pe'],
            [
                'name' => 'Trabajador',
                'nombre' => 'Juan',
                'apellido' => 'Pérez',
                'correo' => 'trabajador@ucv.edu.pe',
                'email' => 'trabajador@ucv.edu.pe',
                'password' => Hash::make('password'),
                'rol_id' => $rolTrabajador->id_rol,
            ]
        );

        // Crear usuario Alumno
        User::updateOrCreate(
            ['email' => 'alumno@ucv.edu.pe'],
            [
                'name' => 'Alumno',
                'nombre' => 'María',
                'apellido' => 'García',
                'correo' => 'alumno@ucv.edu.pe',
                'email' => 'alumno@ucv.edu.pe',
                'password' => Hash::make('password'),
                'rol_id' => $rolAlumno->id_rol,
            ]
        );

        // Crear más trabajadores de ejemplo
        User::updateOrCreate(
            ['email' => 'trabajador2@ucv.edu.pe'],
            [
                'name' => 'Trabajador 2',
                'nombre' => 'Carlos',
                'apellido' => 'Rodríguez',
                'correo' => 'trabajador2@ucv.edu.pe',
                'email' => 'trabajador2@ucv.edu.pe',
                'password' => Hash::make('password'),
                'rol_id' => $rolTrabajador->id_rol,
            ]
        );
    }
}
