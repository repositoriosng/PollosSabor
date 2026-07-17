<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{

protected $table = 'categoria';
    protected $primaryKey = 'idcategoria';
    public $timestamps = false;
    protected $fillable = ['descripcion'];

    // Relación: Una categoría tiene muchos productos
    public function productos() {
        return $this->hasMany(Producto::class, 'idcategoria', 'idcategoria');
    }

    public function subcategorias()
    {
        return $this->hasMany(Subcategoria::class, 'idcategoria', 'idcategoria');
    }
}
