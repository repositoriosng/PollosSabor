<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MesaSeeder extends Seeder
{
    public function run(): void
    {
        $mesas = [
            [
                'idmesa' => 1,
                'descripcion' => 'Mesa 01 - Terraza',
                'capacidad' => 4,
                'ubicacion' => 'Terraza',
                'estado_mesa' => 'Disponible'
            ],
            [
                'idmesa' => 2,
                'descripcion' => 'Mesa 02 - Terraza',
                'capacidad' => 4,
                'ubicacion' => 'Terraza',
                'estado_mesa' => 'Disponible'
            ],
            [
                'idmesa' => 3,
                'descripcion' => 'Mesa 03 - Interior',
                'capacidad' => 6,
                'ubicacion' => 'Interior',
                'estado_mesa' => 'Disponible'
            ],
            [
                'idmesa' => 4,
                'descripcion' => 'Mesa 04 - Interior',
                'capacidad' => 6,
                'ubicacion' => 'Interior',
                'estado_mesa' => 'Disponible'
            ],
            [
                'idmesa' => 5,
                'descripcion' => 'Barra Principal',
                'capacidad' => 8,
                'ubicacion' => 'Barra',
                'estado_mesa' => 'Disponible'
            ],
            [
                'idmesa' => 6,
                'descripcion' => 'Mesa VIP',
                'capacidad' => 10,
                'ubicacion' => 'VIP',
                'estado_mesa' => 'Disponible'
            ]
        ];

        foreach ($mesas as $mesa) {
            DB::table('mesa')->insert($mesa);
        }
    }
}