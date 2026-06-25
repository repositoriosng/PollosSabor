<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $table = 'pago';
    protected $primaryKey = 'idpago';
    public $timestamps = false;

    protected $fillable = [
        'idorden',
        'monto_pagado',
        'metodo_pago',
        'fecha_pago',
        'nro_transaccion',
        'idturno',
    ];

    protected $casts = [
        'fecha_pago' => 'datetime',
        'monto_pagado' => 'decimal:2',
    ];
}
