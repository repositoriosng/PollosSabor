<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perfil extends Model
{
    use HasFactory;

    protected $table = 'perfiles';
    protected $primaryKey = 'idperfil';

    protected $fillable = [
        'nombre',
        'permisos',
        'estado'
    ];

    protected $casts = [
        'permisos' => 'array'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'idperfil', 'idperfil');
    }
}
