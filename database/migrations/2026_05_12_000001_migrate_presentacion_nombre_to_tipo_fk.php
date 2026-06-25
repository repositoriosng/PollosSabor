<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 0. Eliminar la vista v_kds que depende de presentacion.nombre
        DB::statement('DROP VIEW IF EXISTS v_kds');

        // 1. Agregar columna FK nullable primero
        Schema::table('presentacion', function (Blueprint $table) {
            $table->unsignedInteger('id_tipo')->nullable()->after('nombre');
        });

        // 2. Para cada presentación, buscar o crear el tipo correspondiente
        $presentaciones = DB::table('presentacion')->get();

        foreach ($presentaciones as $pres) {
            $nombre = trim($pres->nombre ?? '');

            if ($nombre === '') {
                continue;
            }

            // Buscar coincidencia exacta
            $tipo = DB::table('tipo_presentacion')
                ->where('nombre', $nombre)
                ->first();

            // Buscar coincidencia case-insensitive
            if (!$tipo) {
                $tipo = DB::table('tipo_presentacion')
                    ->whereRaw('LOWER(nombre) = ?', [strtolower($nombre)])
                    ->first();
            }

            // Si no existe, crearlo
            if (!$tipo) {
                $id = DB::table('tipo_presentacion')->insertGetId(['nombre' => ucfirst(strtolower($nombre))], 'id_tipo');
                $tipo = (object) ['id_tipo' => $id];
            }

            DB::table('presentacion')
                ->where('id_presentacion', $pres->id_presentacion)
                ->update(['id_tipo' => $tipo->id_tipo]);
        }

        // 3. Hacer NOT NULL y agregar FK
        Schema::table('presentacion', function (Blueprint $table) {
            $table->unsignedInteger('id_tipo')->nullable(false)->change();
            $table->foreign('id_tipo')->references('id_tipo')->on('tipo_presentacion');
        });

        // 4. Eliminar la columna texto antigua (CASCADE por si quedara alguna dependencia)
        DB::statement('ALTER TABLE presentacion DROP COLUMN nombre CASCADE');

        // 5. Recrear v_kds usando JOIN con tipo_presentacion en lugar de presentacion.nombre
        DB::statement("
            CREATE VIEW v_kds AS
            SELECT
                c.idcomanda,
                c.area_cocina,
                c.hora_entrada,
                (EXTRACT(epoch FROM (CURRENT_TIMESTAMP - c.hora_entrada::timestamp with time zone)) / 60::numeric) AS minutos_espera,
                c.estado AS estado_comanda,
                c.prioridad,
                c.observaciones AS nota_comanda,
                oa.idmesa,
                m.descripcion AS mesa,
                oa.tipo_orden,
                ic.iditemcomanda,
                ic.cantidad,
                pr.nombre AS producto,
                tp.nombre AS presentacion,
                ic.observaciones AS nota_item,
                ic.estado AS estado_item
            FROM comanda c
            JOIN ordenatencion oa ON oa.idorden = c.idorden
            LEFT JOIN mesa m ON m.idmesa = oa.idmesa
            JOIN item_comanda ic ON ic.idcomanda = c.idcomanda
            JOIN presentacion pt ON pt.id_presentacion = ic.iddetalle
            JOIN tipo_presentacion tp ON tp.id_tipo = pt.id_tipo
            JOIN detalle_orden do2 ON do2.iddetalle = ic.iddetalle
            JOIN presentacion pr2 ON pr2.id_presentacion = do2.id_presentacion
            JOIN producto pr ON pr.idproducto = pr2.idproducto
            WHERE c.estado::text = ANY(ARRAY['Pendiente', 'EnPreparacion']::text[])
              AND ic.estado::text <> 'Cancelado'
            ORDER BY c.prioridad DESC, c.hora_entrada
        ");
    }

    public function down(): void
    {
        // Eliminar v_kds actualizada
        DB::statement('DROP VIEW IF EXISTS v_kds');

        // Restaurar columna nombre
        Schema::table('presentacion', function (Blueprint $table) {
            $table->string('nombre', 100)->nullable()->after('id_tipo');
        });

        // Rellenar nombre desde el catálogo
        DB::table('presentacion')
            ->join('tipo_presentacion', 'presentacion.id_tipo', '=', 'tipo_presentacion.id_tipo')
            ->select('presentacion.id_presentacion', 'tipo_presentacion.nombre')
            ->get()
            ->each(function ($row) {
                DB::table('presentacion')
                    ->where('id_presentacion', $row->id_presentacion)
                    ->update(['nombre' => $row->nombre]);
            });

        // Quitar FK y columna id_tipo
        Schema::table('presentacion', function (Blueprint $table) {
            $table->dropForeign(['id_tipo']);
            $table->dropColumn('id_tipo');
        });

        // Recrear v_kds original (con presentacion.nombre)
        DB::statement("
            CREATE VIEW v_kds AS
            SELECT
                c.idcomanda,
                c.area_cocina,
                c.hora_entrada,
                (EXTRACT(epoch FROM (CURRENT_TIMESTAMP - c.hora_entrada::timestamp with time zone)) / 60::numeric) AS minutos_espera,
                c.estado AS estado_comanda,
                c.prioridad,
                c.observaciones AS nota_comanda,
                oa.idmesa,
                m.descripcion AS mesa,
                oa.tipo_orden,
                ic.iditemcomanda,
                ic.cantidad,
                pr.nombre AS producto,
                pt.nombre AS presentacion,
                ic.observaciones AS nota_item,
                ic.estado AS estado_item
            FROM comanda c
            JOIN ordenatencion oa ON oa.idorden = c.idorden
            LEFT JOIN mesa m ON m.idmesa = oa.idmesa
            JOIN item_comanda ic ON ic.idcomanda = c.idcomanda
            JOIN presentacion pt ON pt.id_presentacion = ic.iddetalle
            JOIN detalle_orden do2 ON do2.iddetalle = ic.iddetalle
            JOIN presentacion pr2 ON pr2.id_presentacion = do2.id_presentacion
            JOIN producto pr ON pr.idproducto = pr2.idproducto
            WHERE c.estado::text = ANY(ARRAY['Pendiente', 'EnPreparacion']::text[])
              AND ic.estado::text <> 'Cancelado'
            ORDER BY c.prioridad DESC, c.hora_entrada
        ");
    }
};
