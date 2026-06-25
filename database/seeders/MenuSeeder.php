<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Presentacion;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. CATEGORÍAS
        $catPollos = Categoria::create(['descripcion' => 'Pollos']);
        $catBebidas = Categoria::create(['descripcion' => 'Bebidas']);
        $catExtras = Categoria::create(['descripcion' => 'Porciones / Extras']);

        // 2. PRODUCTOS Y PRESENTACIONES (POLLOS)
        
        // Pollo a la Brasa
        $brasa = Producto::create(['nombre' => 'Pollo a la Brasa', 'idcategoria' => $catPollos->idcategoria]);
        Presentacion::create(['idproducto' => $brasa->idproducto, 'nombre' => 'Entero', 'precio_venta' => 80.00, 'area_cocina' => 'Brasa']);
        Presentacion::create(['idproducto' => $brasa->idproducto, 'nombre' => 'Cuarto', 'precio_venta' => 22.00, 'area_cocina' => 'Brasa']);
        Presentacion::create(['idproducto' => $brasa->idproducto, 'nombre' => 'Económico', 'precio_venta' => 15.00, 'area_cocina' => 'Brasa']);

        // Pollo Broaster
        $broaster = Producto::create(['nombre' => 'Pollo Broaster', 'idcategoria' => $catPollos->idcategoria]);
        Presentacion::create(['idproducto' => $broaster->idproducto, 'nombre' => 'Entero', 'precio_venta' => 85.00, 'area_cocina' => 'Broaster']);
        Presentacion::create(['idproducto' => $broaster->idproducto, 'nombre' => 'Cuarto', 'precio_venta' => 23.00, 'area_cocina' => 'Broaster']);
        Presentacion::create(['idproducto' => $broaster->idproducto, 'nombre' => 'Económico', 'precio_venta' => 16.00, 'area_cocina' => 'Broaster']);

        // Otros Platos
        $milanesa = Producto::create(['nombre' => 'Milanesa de Pollo', 'idcategoria' => $catPollos->idcategoria]);
        Presentacion::create(['idproducto' => $milanesa->idproducto, 'nombre' => 'Completa', 'precio_venta' => 25.00, 'area_cocina' => 'Broaster']);

        $alitas = Producto::create(['nombre' => 'Alitas de Pollo', 'idcategoria' => $catPollos->idcategoria]);
        Presentacion::create(['idproducto' => $alitas->idproducto, 'nombre' => 'Porción (6 unidades)', 'precio_venta' => 30.00, 'area_cocina' => 'Broaster']);

        $salchipapa = Producto::create(['nombre' => 'Salchipapa', 'idcategoria' => $catPollos->idcategoria]);
        Presentacion::create(['idproducto' => $salchipapa->idproducto, 'nombre' => 'Especial', 'precio_venta' => 18.00, 'area_cocina' => 'Broaster']);

        // 3. PRODUCTOS Y PRESENTACIONES (BEBIDAS)
        $gaseosa = Producto::create(['nombre' => 'Gaseosa Coca Cola', 'idcategoria' => $catBebidas->idcategoria]);
        Presentacion::create(['idproducto' => $gaseosa->idproducto, 'nombre' => '2 Litros', 'precio_venta' => 15.00, 'area_cocina' => 'Barra']);
        Presentacion::create(['idproducto' => $gaseosa->idproducto, 'nombre' => '1 Litro', 'precio_venta' => 10.00, 'area_cocina' => 'Barra']);
        Presentacion::create(['idproducto' => $gaseosa->idproducto, 'nombre' => 'Personal', 'precio_venta' => 5.00, 'area_cocina' => 'Barra']);
        Presentacion::create(['idproducto' => $gaseosa->idproducto, 'nombre' => 'Peque (Mini)', 'precio_venta' => 3.00, 'area_cocina' => 'Barra']);

        $jugos = Producto::create(['nombre' => 'Jugos Naturales', 'idcategoria' => $catBebidas->idcategoria]);
        Presentacion::create(['idproducto' => $jugos->idproducto, 'nombre' => 'Jarra', 'precio_venta' => 20.00, 'area_cocina' => 'Barra']);
        Presentacion::create(['idproducto' => $jugos->idproducto, 'nombre' => 'Vaso', 'precio_venta' => 5.00, 'area_cocina' => 'Barra']);

        // 4. PORCIONES EXTRAS
        $extras = Producto::create(['nombre' => 'Extras', 'idcategoria' => $catExtras->idcategoria]);
        Presentacion::create(['idproducto' => $extras->idproducto, 'nombre' => 'Porción de Arroz', 'precio_venta' => 5.00, 'area_cocina' => 'Caja']);
        Presentacion::create(['idproducto' => $extras->idproducto, 'nombre' => 'Presa adicional', 'precio_venta' => 12.00, 'area_cocina' => 'Broaster']);
    }
}