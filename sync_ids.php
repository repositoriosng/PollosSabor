<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

DB::select("SELECT setval(pg_get_serial_sequence('categoria', 'idcategoria'), coalesce(max(idcategoria), 0) + 1, false) FROM categoria;");
DB::select("SELECT setval(pg_get_serial_sequence('producto', 'idproducto'), coalesce(max(idproducto), 0) + 1, false) FROM producto;");
DB::select("SELECT setval(pg_get_serial_sequence('presentacion', 'id_presentacion'), coalesce(max(id_presentacion), 0) + 1, false) FROM presentacion;");

echo "Sync completed.\n";
