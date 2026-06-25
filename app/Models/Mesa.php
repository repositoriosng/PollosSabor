<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesa';
    protected $primaryKey = 'idmesa';
    public $timestamps = false;
    protected $fillable = ['descripcion', 'capacidad', 'ubicacion', 'estado_mesa'];

    public function ordenes()
    {
        return $this->hasMany(OrdenAtencion::class, 'idmesa', 'idmesa');
    }
}