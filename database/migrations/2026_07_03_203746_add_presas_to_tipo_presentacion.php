<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tipo_presentacion', function (Blueprint $table) {
            $table->unsignedInteger('presas_por_unidad')->default(0)->after('nombre');
            // 0 = no aplica cálculo por presas (bebidas, extras, etc.)
            // 1 = Económico  (1 presa)
            // 2 = Cuarto     (2 presas)
            // 4 = Medio      (4 presas)
            // 8 = Pollo Entero (8 presas)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tipo_presentacion', function (Blueprint $table) {
            $table->dropColumn('presas_por_unidad');
        });
    }
};
