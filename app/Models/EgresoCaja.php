<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EgresoCaja extends Model
{
    use HasFactory;

    protected $table = 'egreso_caja';
    protected $primaryKey = 'idegresocaja';
    public $timestamps = false; // No usa created_at/updated_at por defecto.

    protected $fillable = [
        'fecha_hora',
        'monto',
        'concepto',
        'idpersona_usuario',
        'comprobante_nro',
        'idturno',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'monto' => 'decimal:2',
    ];

    public function usuario()
    {
        return $this->belongsTo(Persona::class, 'idpersona_usuario', 'idpersona');
    }

    public function turno()
    {
        return $this->belongsTo(TurnoCaja::class, 'idturno', 'idturno');
    }
}
