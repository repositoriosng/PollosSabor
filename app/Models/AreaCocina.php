<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaCocina extends Model
{
    protected $table      = 'area_cocina';
    protected $primaryKey = 'id_area';
    public    $timestamps = false;
    protected $fillable   = ['nombre'];

    public function presentaciones() {
        return $this->hasMany(Presentacion::class, 'id_area', 'id_area');
    }
}

