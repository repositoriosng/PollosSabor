<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductoAlmacen extends Model
{
    use HasFactory;

    protected $table = 'producto_almacen';
    public $timestamps = false;

    // Dado que no tiene una primary key simple (posiblemente compuesta idproducto, id_almacen)
    // No definimos $primaryKey para evitar errores de Eloquent al guardar si no lo maneja bien.
    // Usualmente se hace update con query builder o se define un id autoincremental.
    
    protected $fillable = [
        'idproducto',
        'id_almacen',
        'stock',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'idproducto', 'idproducto');
    }
}
