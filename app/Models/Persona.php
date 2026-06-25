<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    protected $table = 'persona'; // Nombre exacto en tu SQL
    protected $primaryKey = 'idpersona'; // Tu PK
    public $incrementing = true; // Si es serial/auto-increment
    public $timestamps = false; // La base de datos no tiene created_at / updated_at
    
    // Los campos que se pueden llenar masivamente
    protected $fillable = ['nombre', 'paterno', 'materno', 'mail', 'telefono'];

    // Relación: Una persona es un usuario
    public function usuario() {
        return $this->hasOne(User::class, 'idpersona', 'idpersona');
    }
}
