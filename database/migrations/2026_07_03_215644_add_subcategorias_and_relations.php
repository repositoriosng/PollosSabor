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
        Schema::create('subcategoria', function (Blueprint $table) {
            $table->id('idsubcategoria');
            $table->string('nombre');
            $table->unsignedInteger('idcategoria');
            $table->foreign('idcategoria')->references('idcategoria')->on('categoria')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::table('producto', function (Blueprint $table) {
            $table->unsignedBigInteger('idsubcategoria')->nullable()->after('idcategoria');
            $table->foreign('idsubcategoria')->references('idsubcategoria')->on('subcategoria')->onDelete('set null');
        });

        Schema::table('tipo_presentacion', function (Blueprint $table) {
            $table->unsignedInteger('id_categoria')->nullable()->after('presas_por_unidad');
            $table->foreign('id_categoria')->references('idcategoria')->on('categoria')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tipo_presentacion', function (Blueprint $table) {
            $table->dropForeign(['id_categoria']);
            $table->dropColumn('id_categoria');
        });

        Schema::table('producto', function (Blueprint $table) {
            $table->dropForeign(['idsubcategoria']);
            $table->dropColumn('idsubcategoria');
        });

        Schema::dropIfExists('subcategoria');
    }
};
