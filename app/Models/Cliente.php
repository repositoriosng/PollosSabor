<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'cliente';
    protected $primaryKey = 'idpersona';
    public $incrementing = false; // Como idpersona es FK de la tabla persona
    public $timestamps = false;

    protected $fillable = [
        'idpersona',
        'ci_nit',
        'celular',
        'direccion',
        'puntos_lealtad',
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'idpersona', 'idpersona');
    }
}
