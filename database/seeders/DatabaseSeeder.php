<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Inserta en las tablas reales de PostgreSQL: persona + usuario
     */
    public function run(): void
    {
        $empleados = [
            [
                'nombre'   => 'Administrador',
                'paterno'  => 'Sistema',
                'materno'  => null,
                'mail'     => 'admin@pollos.com',
                'telefono' => null,
                'login'    => 'admin@pollos.com',
                'password' => Hash::make('password'),
                'rol'      => 'Admin',
                'estado'   => true,
            ],
            [
                'nombre'   => 'Juan',
                'paterno'  => 'Pérez',
                'materno'  => 'López',
                'mail'     => 'mesero@pollos.com',
                'telefono' => '70011001',
                'login'    => 'mesero@pollos.com',
                'password' => Hash::make('password'),
                'rol'      => 'Mesero',
                'estado'   => true,
            ],
            [
                'nombre'   => 'María',
                'paterno'  => 'Gómez',
                'materno'  => 'Ríos',
                'mail'     => 'cajero@pollos.com',
                'telefono' => '70022002',
                'login'    => 'cajero@pollos.com',
                'password' => Hash::make('password'),
                'rol'      => 'Cajero',
                'estado'   => true,
            ],
            [
                'nombre'   => 'Carlos',
                'paterno'  => 'Mamani',
                'materno'  => 'Quispe',
                'mail'     => 'cocinero@pollos.com',
                'telefono' => '70033003',
                'login'    => 'cocinero@pollos.com',
                'password' => Hash::make('password'),
                'rol'      => 'Cocinero',
                'estado'   => true,
            ],
        ];

        foreach ($empleados as $emp) {
            // Evitar duplicados por login
            $existe = DB::table('usuario')->where('login', $emp['login'])->exists();
            if ($existe) continue;

            // 1. Insertar en persona
            $idPersona = DB::table('persona')->insertGetId([
                'nombre'   => $emp['nombre'],
                'paterno'  => $emp['paterno'],
                'materno'  => $emp['materno'],
                'mail'     => $emp['mail'],
                'telefono' => $emp['telefono'],
            ], 'idpersona');

            // 2. Insertar en usuario con el mismo ID
            DB::table('usuario')->insert([
                'idpersona' => $idPersona,
                'login'     => $emp['login'],
                'password'  => $emp['password'],
                'rol'       => $emp['rol'],
                'estado'    => $emp['estado'],
            ]);
        }

        // Ejecutar seeders adicionales
        $this->call([
            MesaSeeder::class,
            AlmacenSeeder::class,
            MenuSeeder::class,
            UsuarioSeeder::class,
        ]);
    }
}
