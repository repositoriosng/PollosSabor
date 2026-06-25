<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insumo extends Model {
    protected $table = 'insumos';
    protected $primaryKey = 'id_insumo';
    public $timestamps = false;
    protected $fillable = ['id_insumo', 'nombre', 'id_unidad', 'stock_minimo', 'precio_costo_actual'];

    // Relación con Unidad de Medida
    public function unidadMedida() {
        return $this->belongsTo(UnidadMedida::class, 'id_unidad', 'id_unidad');
    }

    // Relación con Almacenes (Muchos a Muchos)
    public function almacenes() {
        return $this->belongsToMany(Almacen::class, 'insumo_almacen', 'id_insumo', 'id_almacen')
                    ->withPivot('stock_actual');
    }
}