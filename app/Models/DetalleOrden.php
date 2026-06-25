<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleOrden extends Model
{
    protected $table = 'detalle_orden';
    protected $primaryKey = 'iddetalle';
    public $timestamps = false;
    protected $fillable = [
        'idorden',
        'id_presentacion',
        'idmenu',
        'cantidad',
        'precio_unitario_cobrado',
        'subtotal',
        'estado_item',
        'observaciones',
    ];

    public function orden()
    {
        return $this->belongsTo(OrdenAtencion::class, 'idorden', 'idorden');
    }

    public function presentacion()
    {
        return $this->belongsTo(Presentacion::class, 'id_presentacion', 'id_presentacion');
    }
}
