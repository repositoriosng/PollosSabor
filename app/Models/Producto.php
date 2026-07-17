<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'producto';
    protected $primaryKey = 'idproducto';
    public $timestamps = false;
    protected $fillable = ['nombre', 'descripcion', 'idcategoria', 'idsubcategoria', 'imagen', 'es_de_almacen'];

    // Relación inversa: Un producto pertenece a una categoría
    public function categoria() {
        return $this->belongsTo(Categoria::class, 'idcategoria', 'idcategoria');
    }

    public function subcategoria() {
        return $this->belongsTo(Subcategoria::class, 'idsubcategoria', 'idsubcategoria');
    }

    // Relación: Un producto tiene muchas presentaciones (1/4 pollo, 1/2 pollo, etc.)
    public function presentaciones() {
        return $this->hasMany(Presentacion::class, 'idproducto', 'idproducto');
    }

    public function almacen() {
        return $this->hasOne(ProductoAlmacen::class, 'idproducto', 'idproducto');
    }
    public function getImagenUrlAttribute()
    {
        return $this->imagen 
        ? asset('storage/' . $this->imagen) 
        : asset('images/placeholder-pollo.png');
    }
}
