<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presentacion extends Model
{
    protected $table = 'presentacion';
    protected $primaryKey = 'id_presentacion';
    public $timestamps = false;
    protected $fillable = ['idproducto', 'id_tipo', 'precio_venta', 'disponible', 'id_area', 'imagen'];

    public function producto() {
        
        return $this->belongsTo(Producto::class, 'idproducto', 'idproducto');
    }

    public function getImagenUrlAttribute()
    {
        if ($this->imagen) {
            return asset('storage/' . $this->imagen);
        }
        return asset('images/placeholder-pollo.png');
    }

    public function tipoPresentacion() {

        return $this->belongsTo(TipoPresentacion::class, 'id_tipo', 'id_tipo');
    }

    public function areaCocina() {

        return $this->belongsTo(AreaCocina::class, 'id_area', 'id_area');
    }
}
