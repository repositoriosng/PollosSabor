<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Agregar columna FK (nullable para poder migrar datos primero)
        Schema::table('presentacion', function (Blueprint $table) {
            $table->unsignedInteger('id_area')->nullable()->after('area_cocina');
        });

        // 2. Mapear valores de texto a IDs de la tabla area_cocina
        $areas = DB::table('area_cocina')->pluck('id_area', 'nombre');

        DB::table('presentacion')->get()->each(function ($pres) use ($areas) {
            $idArea = $areas[$pres->area_cocina] ?? null;

            // Si el texto no coincide exactamente, buscar por LIKE (insensible a mayúsculas)
            if (!$idArea) {
                $area = DB::table('area_cocina')
                    ->whereRaw('LOWER(nombre) = ?', [strtolower($pres->area_cocina)])
                    ->first();
                $idArea = $area?->id_area;
            }

            // Si sigue sin coincidir, insertar el área como nueva
            if (!$idArea) {
                $idArea = DB::table('area_cocina')->insertGetId(['nombre' => ucfirst(strtolower($pres->area_cocina))]);
            }

            DB::table('presentacion')
                ->where('id_presentacion', $pres->id_presentacion)
                ->update(['id_area' => $idArea]);
        });

        // 3. Hacer NOT NULL y agregar FK
        Schema::table('presentacion', function (Blueprint $table) {
            $table->unsignedInteger('id_area')->nullable(false)->change();
            $table->foreign('id_area')->references('id_area')->on('area_cocina');
        });

        // 4. Eliminar la columna de texto antigua
        Schema::table('presentacion', function (Blueprint $table) {
            $table->dropColumn('area_cocina');
        });
    }

    public function down(): void
    {
        Schema::table('presentacion', function (Blueprint $table) {
            $table->string('area_cocina', 50)->nullable()->after('id_area');
        });

        // Restaurar datos de texto desde la relación
        DB::table('presentacion')
            ->join('area_cocina', 'presentacion.id_area', '=', 'area_cocina.id_area')
            ->select('presentacion.id_presentacion', 'area_cocina.nombre')
            ->get()
            ->each(function ($row) {
                DB::table('presentacion')
                    ->where('id_presentacion', $row->id_presentacion)
                    ->update(['area_cocina' => $row->nombre]);
            });

        Schema::table('presentacion', function (Blueprint $table) {
            $table->dropForeign(['id_area']);
            $table->dropColumn('id_area');
        });
    }
};
