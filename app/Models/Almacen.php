<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Almacen extends Model {
    protected $table = 'almacen';
    protected $primaryKey = 'id_almacen';
    public $timestamps = false;
    protected $fillable = ['id_almacen', 'nombre', 'direccion'];
}