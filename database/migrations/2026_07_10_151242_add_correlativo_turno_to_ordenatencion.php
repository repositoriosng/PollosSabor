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
        Schema::table('ordenatencion', function (Blueprint $table) {
            $table->integer('correlativo_turno')->nullable()->after('idorden')->comment('Numero de pedido dentro del turno');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordenatencion', function (Blueprint $table) {
            $table->dropColumn('correlativo_turno');
        });
    }
};
