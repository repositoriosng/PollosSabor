<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Almacen;
use App\Models\Insumo;

class AlmacenSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear Almacenes
        $almacenPrincipal = Almacen::create([
            'nombre' => 'Almacén Principal',
            'direccion' => 'Local Central - Cuarto Frío'
        ]);
        
        $almacenBarra = Almacen::create([
            'nombre' => 'Almacén Barra / Bebidas',
            'direccion' => 'Área de Caja y Barra'
        ]);

        // 2. Crear Insumos (Materias Primas)
        $pollo = Insumo::create([
            'nombre' => 'Pollo Entero Crudo',
            'unidad_medida' => 'Unidades',
            'stock_minimo' => 20,
            'precio_costo_actual' => 45.00
        ]);

        $papas = Insumo::create([
            'nombre' => 'Papas Peladas',
            'unidad_medida' => 'Kg',
            'stock_minimo' => 30,
            'precio_costo_actual' => 8.50
        ]);

        $aceite = Insumo::create([
            'nombre' => 'Aceite Vegetal',
            'unidad_medida' => 'Litros',
            'stock_minimo' => 15,
            'precio_costo_actual' => 12.00
        ]);

        $cocaCola = Insumo::create([
            'nombre' => 'Coca Cola 2L (Botella)',
            'unidad_medida' => 'Unidades',
            'stock_minimo' => 24, // 4 paquetes de 6
            'precio_costo_actual' => 10.00
        ]);

        // 3. Asignar Stock en Almacenes (Tabla Pivote)
        
        // Pollo: 15 en almacén principal (CRÍTICO - Por debajo de 20)
        $pollo->almacenes()->attach($almacenPrincipal->id_almacen, ['stock_actual' => 15]);

        // Papas: 50 kg en principal (ÓPTIMO - Por encima de 30)
        $papas->almacenes()->attach($almacenPrincipal->id_almacen, ['stock_actual' => 50]);

        // Aceite: 10 en principal, 2 en barra (Total 12 - CRÍTICO - Por debajo de 15)
        $aceite->almacenes()->attach($almacenPrincipal->id_almacen, ['stock_actual' => 10]);
        $aceite->almacenes()->attach($almacenBarra->id_almacen, ['stock_actual' => 2]);

        // Coca Cola: 40 en almacén principal, 10 en barra (Total 50 - ÓPTIMO - Por encima de 24)
        $cocaCola->almacenes()->attach($almacenPrincipal->id_almacen, ['stock_actual' => 40]);
        $cocaCola->almacenes()->attach($almacenBarra->id_almacen, ['stock_actual' => 10]);
    }
}
