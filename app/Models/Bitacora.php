<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    use HasFactory;

    protected $table = 'bitacora';
    protected $primaryKey = 'idbitacora';
    public $timestamps = false; // We use fecha_hora directly

    protected $fillable = [
        'idpersona_usuario',
        'fecha_hora',
        'tabla_afectada',
        'accion',
        'descripcion_cambio',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'idpersona_usuario', 'idpersona');
    }
}
