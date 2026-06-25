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
        // Crear la secuencia para auto-incremento
        DB::statement('CREATE SEQUENCE IF NOT EXISTS menu_idmenu_seq OWNED BY menu.idmenu;');
        // Sincronizar la secuencia con el valor máximo actual (si hay datos)
        DB::statement("SELECT setval('menu_idmenu_seq', COALESCE((SELECT MAX(idmenu) FROM menu), 1), COALESCE((SELECT MAX(idmenu) FROM menu), 0) > 0);");
        // Asignar el default a la columna idmenu
        DB::statement("ALTER TABLE menu ALTER COLUMN idmenu SET DEFAULT nextval('menu_idmenu_seq');");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE menu ALTER COLUMN idmenu DROP DEFAULT;');
        DB::statement('DROP SEQUENCE IF EXISTS menu_idmenu_seq;');
    }
};
