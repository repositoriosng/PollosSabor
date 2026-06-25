<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $table = 'receta';
    public $timestamps = false;
    protected $fillable = ['id_presentacion', 'id_insumo', 'cantidad_requerida'];
}
