<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    use HasFactory;

    protected $table = 'factura';
    protected $primaryKey = 'idfactura';
    public $timestamps = false;

    protected $fillable = [
        'idorden',
        'idturno',
        'nro_factura',
        'nro_autorizacion',
        'fecha_emision',
        'fecha_limite_emision',
        'ci_nit_comprador',
        'razon_social',
        'monto_total',
        'descuento',
        'monto_base_cf',
        'ice',
        'iehd',
        'ipj',
        'estado',
        'motivo_anulacion',
        'idpersona_cajero',
    ];

    protected $casts = [
        'fecha_emision' => 'datetime',
        'fecha_limite_emision' => 'date',
        'monto_total' => 'decimal:2',
        'descuento' => 'decimal:2',
        'monto_base_cf' => 'decimal:2',
    ];
}
