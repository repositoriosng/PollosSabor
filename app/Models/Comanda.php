<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comanda extends Model
{
    protected $table = 'comanda';
    protected $primaryKey = 'idcomanda';
    public $timestamps = false;
    protected $fillable = [
        'idorden',
        'area_cocina',
        'hora_entrada',
        'hora_listo',
        'hora_entregado',
        'estado',
        'prioridad',
        'observaciones',
    ];

    public function items()
    {
        return $this->hasMany(ItemComanda::class, 'idcomanda', 'idcomanda');
    }

    public function orden()
    {
        return $this->belongsTo(OrdenAtencion::class, 'idorden', 'idorden');
    }
}
