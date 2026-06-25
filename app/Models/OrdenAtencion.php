<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenAtencion extends Model
{
    protected $table = 'ordenatencion';
    protected $primaryKey = 'idorden';
    public $timestamps = false;
    protected $fillable = [
        'fecha_hora_apertura',
        'fecha_hora_cierre',
        'estado',
        'montototal',
        'idpersona_usuario',
        'idpersona_cliente',
        'idmesa',
        'nro_comensales',
        'tipo_orden',
    ];

    public function detalles()
    {
        return $this->hasMany(DetalleOrden::class, 'idorden', 'idorden');
    }
}

