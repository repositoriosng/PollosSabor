<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemComanda extends Model
{
    protected $table = 'item_comanda';
    protected $primaryKey = 'iditemcomanda';
    public $timestamps = false;
    protected $fillable = [
        'idcomanda',
        'iddetalle',
        'cantidad',
        'estado',
        'observaciones',
        'hora_inicio',
        'hora_listo',
    ];

    public function comanda()
    {
        return $this->belongsTo(Comanda::class, 'idcomanda', 'idcomanda');
    }

    public function presentacion()
    {
        return $this->belongsTo(Presentacion::class, 'iddetalle', 'id_presentacion');
    }
}
