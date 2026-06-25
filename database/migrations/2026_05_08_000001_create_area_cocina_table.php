<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('area_cocina', function (Blueprint $table) {
            $table->increments('id_area');
            $table->string('nombre', 80)->unique();
        });

        // Datos iniciales (los mismos que estaban hardcodeados en el datalist)
        DB::table('area_cocina')->insert([
            ['nombre' => 'Brasa'],
            ['nombre' => 'Broaster'],
            ['nombre' => 'Cocina'],
            ['nombre' => 'Frituras'],
            ['nombre' => 'Barra'],
            ['nombre' => 'Caja'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('area_cocina');
    }
};
