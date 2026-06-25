<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Añadir el nuevo campo
        Schema::table('insumos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_unidad')->nullable()->after('nombre');
        });

        // 2. Migrar los datos
        // Mapeamos los valores string a los IDs de la tabla unidad_medida
        $unidadesStr = DB::table('insumos')->select('unidad_medida')->distinct()->pluck('unidad_medida');
        
        foreach ($unidadesStr as $str) {
            if (empty($str)) continue;
            // Buscamos si existe una unidad con ese nombre exacto
            $unidad = DB::table('unidad_medida')->where('nombre', $str)->first();
            
            // Si no existe, buscamos equivalencias o la creamos
            if (!$unidad) {
                if (strtolower($str) === 'litros' || strtolower($str) === 'litro') {
                    $unidad = DB::table('unidad_medida')->where('nombre', 'L')->first();
                } elseif (strtolower($str) === 'gramos') {
                    $unidad = DB::table('unidad_medida')->where('nombre', 'Gr')->first();
                } elseif (strtolower($str) === 'kilos' || strtolower($str) === 'kilogramos') {
                    $unidad = DB::table('unidad_medida')->where('nombre', 'Kg')->first();
                }
                
                // Si aún no existe, creamos el registro en la tabla unidad_medida
                if (!$unidad) {
                    $id = DB::table('unidad_medida')->insertGetId(['nombre' => $str]);
                    $unidad = (object) ['id_unidad' => $id];
                }
            }
            
            if ($unidad) {
                DB::table('insumos')
                  ->where('unidad_medida', $str)
                  ->update(['id_unidad' => $unidad->id_unidad]);
            }
        }

        // Si quedó algún insumo sin id_unidad, asignarle la unidad por defecto (asumimos la 1 o creamos "Genérica")
        $defaultUnidad = DB::table('unidad_medida')->first();
        if ($defaultUnidad) {
            DB::table('insumos')->whereNull('id_unidad')->update(['id_unidad' => $defaultUnidad->id_unidad]);
        }

        // 3. Modificar la columna para no permitir nulos y añadir constraint
        Schema::table('insumos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_unidad')->nullable(false)->change();
            $table->foreign('id_unidad')->references('id_unidad')->on('unidad_medida')->onDelete('cascade');
        });

        // 4. Eliminar la columna de texto antigua
        Schema::table('insumos', function (Blueprint $table) {
            $table->dropColumn('unidad_medida');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Restaurar columna de texto
        Schema::table('insumos', function (Blueprint $table) {
            $table->string('unidad_medida', 20)->nullable()->after('id_unidad');
        });

        // 2. Revertir datos
        $insumos = DB::table('insumos')
            ->join('unidad_medida', 'insumos.id_unidad', '=', 'unidad_medida.id_unidad')
            ->select('insumos.id_insumo', 'unidad_medida.nombre')
            ->get();
            
        foreach ($insumos as $ins) {
            DB::table('insumos')
                ->where('id_insumo', $ins->id_insumo)
                ->update(['unidad_medida' => $ins->nombre]);
        }

        // 3. Eliminar constraint y foreign key
        Schema::table('insumos', function (Blueprint $table) {
            $table->dropForeign(['id_unidad']);
            $table->dropColumn('id_unidad');
        });
    }
};
