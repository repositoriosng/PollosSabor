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
        // 1. ordenatencion
        DB::statement('CREATE SEQUENCE IF NOT EXISTS ordenatencion_idorden_seq OWNED BY ordenatencion.idorden;');
        DB::statement("SELECT setval('ordenatencion_idorden_seq', COALESCE((SELECT MAX(idorden) FROM ordenatencion), 1), COALESCE((SELECT MAX(idorden) FROM ordenatencion), 0) > 0);");
        DB::statement("ALTER TABLE ordenatencion ALTER COLUMN idorden SET DEFAULT nextval('ordenatencion_idorden_seq');");

        // 2. detalle_orden
        DB::statement('CREATE SEQUENCE IF NOT EXISTS detalle_orden_iddetalle_seq OWNED BY detalle_orden.iddetalle;');
        DB::statement("SELECT setval('detalle_orden_iddetalle_seq', COALESCE((SELECT MAX(iddetalle) FROM detalle_orden), 1), COALESCE((SELECT MAX(iddetalle) FROM detalle_orden), 0) > 0);");
        DB::statement("ALTER TABLE detalle_orden ALTER COLUMN iddetalle SET DEFAULT nextval('detalle_orden_iddetalle_seq');");

        // 3. comanda
        DB::statement('CREATE SEQUENCE IF NOT EXISTS comanda_idcomanda_seq OWNED BY comanda.idcomanda;');
        DB::statement("SELECT setval('comanda_idcomanda_seq', COALESCE((SELECT MAX(idcomanda) FROM comanda), 1), COALESCE((SELECT MAX(idcomanda) FROM comanda), 0) > 0);");
        DB::statement("ALTER TABLE comanda ALTER COLUMN idcomanda SET DEFAULT nextval('comanda_idcomanda_seq');");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE comanda ALTER COLUMN idcomanda DROP DEFAULT;');
        DB::statement('DROP SEQUENCE IF EXISTS comanda_idcomanda_seq;');

        DB::statement('ALTER TABLE detalle_orden ALTER COLUMN iddetalle DROP DEFAULT;');
        DB::statement('DROP SEQUENCE IF EXISTS detalle_orden_iddetalle_seq;');

        DB::statement('ALTER TABLE ordenatencion ALTER COLUMN idorden DROP DEFAULT;');
        DB::statement('DROP SEQUENCE IF EXISTS ordenatencion_idorden_seq;');
    }
};
