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
        // Drop the existing constraint
        DB::statement('ALTER TABLE item_comanda DROP CONSTRAINT IF EXISTS item_comanda_estado_check');
        
        // Create the new constraint including 'Entregado'
        DB::statement("ALTER TABLE item_comanda ADD CONSTRAINT item_comanda_estado_check CHECK (estado::text = ANY (ARRAY['Pendiente'::character varying, 'EnPreparacion'::character varying, 'Listo'::character varying, 'Entregado'::character varying, 'Cancelado'::character varying]::text[]))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE item_comanda DROP CONSTRAINT IF EXISTS item_comanda_estado_check');
        DB::statement("ALTER TABLE item_comanda ADD CONSTRAINT item_comanda_estado_check CHECK (estado::text = ANY (ARRAY['Pendiente'::character varying, 'EnPreparacion'::character varying, 'Listo'::character varying, 'Cancelado'::character varying]::text[]))");
    }
};
