<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TurnoCaja extends Model
{
    use HasFactory;

    protected $table = 'turnocaja';
    protected $primaryKey = 'idturno';
    public $timestamps = false; // Según el esquema original, la tabla no usa created_at/updated_at por defecto.

    protected $fillable = [
        'idpersona_cajero',
        'fecha_apertura',
        'fecha_cierre',
        'monto_base',
        'monto_cierre_real',
        'monto_cierre_sistema',
        'diferencia',
        'observaciones',
        'estado',
    ];

    protected $casts = [
        'fecha_apertura' => 'datetime',
        'fecha_cierre' => 'datetime',
        'monto_base' => 'decimal:2',
        'monto_cierre_real' => 'decimal:2',
        'monto_cierre_sistema' => 'decimal:2',
        'diferencia' => 'decimal:2',
    ];

    public function cajero()
    {
        return $this->belongsTo(Persona::class, 'idpersona_cajero', 'idpersona');
    }

    public function egresos()
    {
        return $this->hasMany(EgresoCaja::class, 'idturno', 'idturno');
    }
}
